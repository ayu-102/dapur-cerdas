<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SpoonacularService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.spoonacular.key', env('SPOONACULAR_API_KEY', ''));
        $this->baseUrl = 'https://api.spoonacular.com/recipes';
    }

    /**
     * Cari resep berdasarkan daftar bahan makanan
     */
    public function searchByIngredients(array $ingredients, int $number = 5): array
    {
        if (empty($this->apiKey)) {
            Log::warning('Spoonacular API Key tidak ditemukan.');
            return [];
        }

        try {
            $ingredientsString = implode(',', $ingredients);

            // 1. Request daftar resep berdasarkan bahan
            $response = Http::get("{$this->baseUrl}/findByIngredients", [
                'apiKey' => $this->apiKey,
                'ingredients' => $ingredientsString,
                'number' => $number,
                'ranking' => 1, // Maksimalkan kecocokan bahan
                'ignorePantry' => true,
            ]);

            if ($response->failed()) {
                Log::error('Spoonacular API Error (findByIngredients): ' . $response->body());
                return [];
            }

            $recipesData = $response->json();
            $results = [];

            foreach ($recipesData as $recipe) {
                // 2. Ambil detail instruksi/langkah masak untuk tiap resep
                $detail = $this->getRecipeInformation($recipe['id']);

                // MAPPING BAHAN BESERTA TAKARAN/AMOUNT
                $matchedIngredients = array_map(function ($item) {
                    $unit = trim(($item['amount'] ?? '') . ' ' . ($item['unit'] ?? ''));
                    return [
                        'name' => $item['name'] ?? '',
                        'amount' => !empty($unit) ? $unit : 'Secukupnya'
                    ];
                }, $recipe['usedIngredients'] ?? []);

                $missingIngredients = array_map(function ($item) {
                    $unit = trim(($item['amount'] ?? '') . ' ' . ($item['unit'] ?? ''));
                    return [
                        'name' => $item['name'] ?? '',
                        'amount' => !empty($unit) ? $unit : 'Secukupnya'
                    ];
                }, $recipe['missedIngredients'] ?? []);

                // Ambil instruksi teks
                $instructions = $detail['instructions'] ?? '';
                if (empty($instructions) && !empty($detail['analyzedInstructions'][0]['steps'])) {
                    $steps = array_column($detail['analyzedInstructions'][0]['steps'], 'step');
                    $instructions = implode("\n", $steps);
                }

                // Bersihkan tag HTML dari instruksi jika ada
                $instructions = strip_tags($instructions);

                $results[] = [
                    'id' => $recipe['id'],
                    'title' => $recipe['title'],
                    'image' => $recipe['image'] ?? null,
                    'description' => 'Resep dari Spoonacular API',
                    'cooking_time_minutes' => $detail['readyInMinutes'] ?? 30,
                    'instructions' => $instructions ?: 'Instruksi tidak tersedia dalam Bahasa Indonesia.',
                    'matched_ingredients' => $matchedIngredients,
                    'missing_ingredients' => $missingIngredients,
                    'source' => 'spoonacular',
                ];
            }

            return $results;
        } catch (\Throwable $e) {
            Log::error('Exception pada SpoonacularService: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Ambil informasi detail resep berdasarkan ID Spoonacular
     */
    public function getRecipeInformation(int $id): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/{$id}/information", [
                'apiKey' => $this->apiKey,
            ]);

            return $response->successful() ? $response->json() : [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}
