<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $endpoint;

    public function __construct()
    {
        $this->apiKey = trim(config('services.gemini.key', env('GEMINI_API_KEY', '')));
        $this->endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';
    }

    /**
     * Generate recipe recommendations based on available ingredients.
     *
     * @param array $ingredients
     * @return array  Array of recipe associative arrays, or empty on failure.
     */
    public function generateRecipes(array $ingredients): array
    {
        if (empty($this->apiKey)) {
            Log::warning('GeminiService: GEMINI_API_KEY kosong di .env');
            return [];
        }

        $ingredientList = implode(', ', $ingredients);

        // Prompt eksplisit — minta HANYA JSON, tanpa markdown wrapper
        $prompt = "Saya punya bahan: {$ingredientList}. "
            . "Buatkan 3 resep masakan Indonesia yang kreatif dan cocok dari bahan tersebut. "
            . "Kembalikan HANYA format JSON array of objects, tanpa teks pengantar, tanpa markdown, tanpa kode blok. "
            . "Setiap object wajib memiliki key berikut (tipe data tepat): "
            . "title (string), description (string), cooking_time_minutes (integer), "
            . "instructions (string dengan newline antar langkah bernomor), "
            . "matched_ingredients (array of string), missing_ingredients (array of string).";

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type'   => 'application/json',
                    'x-goog-api-key' => $this->apiKey,
                ])
                ->post($this->endpoint, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature'     => 0.7,
                        'maxOutputTokens' => 2048,
                    ],
                ]);

            if ($response->failed()) {
                Log::error('GeminiService: HTTP request gagal.', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return [];
            }

            $body    = $response->json();
            $rawText = $body['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$rawText) {
                Log::error('GeminiService: Tidak ada teks dalam respons.', ['body' => $body]);
                return [];
            }

            Log::info('GeminiService: Raw response diterima.', ['raw' => substr($rawText, 0, 300)]);

            // Coba ekstrak JSON dari respons (bersihkan markdown code block jika ada)
            $jsonText = $this->extractJson($rawText);

            $recipes = json_decode($jsonText, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('GeminiService: json_decode gagal.', [
                    'json_error' => json_last_error_msg(),
                    'cleaned'    => $jsonText,
                ]);
                return [];
            }

            // Jika Gemini mengembalikan object tunggal (bukan array), bungkus jadi array
            if (isset($recipes['title'])) {
                $recipes = [$recipes];
            }

            if (!is_array($recipes)) {
                Log::error('GeminiService: Hasil decode bukan array.', ['decoded' => $recipes]);
                return [];
            }

            return $recipes;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('GeminiService: Koneksi gagal.', ['error' => $e->getMessage()]);
            return [];
        } catch (\Throwable $e) {
            Log::error('GeminiService: Error tak terduga.', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Ekstrak JSON bersih dari teks yang mungkin mengandung markdown code block.
     */
    private function extractJson(string $rawText): string
    {
        $text = trim($rawText);

        // Hapus markdown code block ```json ... ``` atau ``` ... ```
        if (preg_match('/```(?:json)?\s*([\s\S]+?)\s*```/', $text, $matches)) {
            return trim($matches[1]);
        }

        // Coba langsung ambil konten dari karakter [ pertama sampai ] terakhir
        $start = strpos($text, '[');
        $end   = strrpos($text, ']');
        if ($start !== false && $end !== false && $end > $start) {
            return substr($text, $start, $end - $start + 1);
        }

        // Fallback: kembalikan teks mentah
        return $text;
    }
}
