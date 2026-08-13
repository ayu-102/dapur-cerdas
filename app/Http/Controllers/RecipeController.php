<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\Ingredient;
use App\Services\GeminiService;
use App\Services\SpoonacularService;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    protected GeminiService $geminiService;
    protected SpoonacularService $spoonacularService;

    public function __construct(GeminiService $geminiService, SpoonacularService $spoonacularService)
    {
        $this->geminiService = $geminiService;
        $this->spoonacularService = $spoonacularService;
    }

    public function index()
    {
        return view('recipes.index');
    }

    public function search(Request $request)
    {
        $input = $request->input('ingredients', []);

        if (is_string($input)) {
            $input = explode(',', $input);
        }

        $inputIngredients = array_values(array_filter(array_map('trim', $input)));

        if (empty($inputIngredients)) {
            return redirect()->route('recipes.index')->with('error', 'Silakan masukkan minimal satu bahan.');
        }

        $inputIngredientsLower = array_map('strtolower', $inputIngredients);

        // 1. Hasil dari Database Lokal
        $dbRecipes = Recipe::whereHas('ingredients', function ($query) use ($inputIngredientsLower) {
            $query->where(function ($q) use ($inputIngredientsLower) {
                foreach ($inputIngredientsLower as $inputItem) {
                    $q->orWhereRaw('LOWER(name) LIKE ?', ['%' . $inputItem . '%']);
                }
            });
        })->with('ingredients')->get();

        $dbResults = [];

        foreach ($dbRecipes as $recipe) {
            $recipeIngredients = $recipe->ingredients;
            $matchCount = 0;
            $matchedIngredients = [];
            $missingIngredients = [];

            foreach ($recipeIngredients as $ri) {
                $isMatch = false;
                $ingName = strtolower($ri->name);
                foreach ($inputIngredientsLower as $inputItem) {
                    if (str_contains($ingName, $inputItem)) {
                        $isMatch = true;
                        break;
                    }
                }

                if ($isMatch) {
                    $matchCount++;
                    $matchedIngredients[] = $ri;
                } else {
                    $missingIngredients[] = $ri;
                }
            }

            $totalIngredients = $recipeIngredients->count();

            if ($matchCount > 0) {
                $percentage = $totalIngredients > 0 ? round(($matchCount / $totalIngredients) * 100) : 0;

                // Batasi minimal kecocokan 30% agar resep yang kurang relevan tidak ikut tampil
                if ($percentage >= 30) {
                    $recipe->match_count = $matchCount;
                    $recipe->match_percentage = $percentage;
                    $recipe->match_status = ($percentage == 100) ? 'Lengkap' : 'Kurang bahan';
                    $recipe->matched_ingredients = collect($matchedIngredients);
                    $recipe->missing_ingredients = collect($missingIngredients);
                    $recipe->source = 'database';

                    $dbResults[] = $recipe;
                }
            }
        }

        usort($dbResults, function ($a, $b) {
            if ($a->match_count == $b->match_count) {
                return $b->match_percentage <=> $a->match_percentage;
            }
            return $b->match_count <=> $a->match_count;
        });

        // 2. Hasil dari Gemini AI
        $aiResults = [];
        $aiError = null;

        try {
            $rawAiRecipes = $this->geminiService->generateRecipes($inputIngredients);

            foreach ($rawAiRecipes as $item) {
                if (empty($item['title']) || empty($item['instructions'])) {
                    continue;
                }

                $matchedArr = collect($item['matched_ingredients'] ?? []);
                $missingArr = collect($item['missing_ingredients'] ?? []);
                $totalCount = $matchedArr->count() + $missingArr->count();
                $matchCount = $matchedArr->count();
                $percentage = $totalCount > 0 ? round(($matchCount / $totalCount) * 100) : 0;

                $aiRecipe = (object) [
                    'id' => null,
                    'title' => $item['title'],
                    'image' => null,
                    'description' => $item['description'] ?? '',
                    'cooking_time_minutes' => (int) ($item['cooking_time_minutes'] ?? 0),
                    'instructions' => is_array($item['instructions']) ? implode("\n", $item['instructions']) : $item['instructions'],
                    'match_count' => $matchCount,
                    'match_percentage' => $percentage,
                    'match_status' => ($percentage == 100) ? 'Lengkap' : 'Kurang bahan',
                    'matched_ingredients' => $matchedArr,
                    'missing_ingredients' => $missingArr,
                    'source' => 'ai',
                ];

                $aiResults[] = $aiRecipe;
            }
        } catch (\Throwable $e) {
            $aiError = 'Rekomendasi AI tidak tersedia saat ini. Menampilkan hasil dari database dan Spoonacular.';
        }

        // 3. Hasil dari Spoonacular API
        $spoonacularResults = [];

        try {
            $rawSpoonacular = $this->spoonacularService->searchByIngredients($inputIngredients, 3);

            foreach ($rawSpoonacular as $item) {
                $matchedArr = collect($item['matched_ingredients'] ?? []);
                $missingArr = collect($item['missing_ingredients'] ?? []);

                $totalCount = $matchedArr->count() + $missingArr->count();
                $matchCount = $matchedArr->count();
                $percentage = $totalCount > 0 ? round(($matchCount / $totalCount) * 100) : 0;

                // --- FORMASI INSTRUKSI SPOONACULAR ---
                $rawInstructions = strip_tags($item['instructions'] ?? '');

                // Hapus kata "Directions:" jika ada di awal teks
                $rawInstructions = preg_replace('/^Directions:\s*/i', '', $rawInstructions);

                // Jika instruksi tidak punya karakter newline (\n), pisahkan per kalimat berdasarkan tanda titik (.)
                if (!str_contains($rawInstructions, "\n")) {
                    $formattedInstructions = preg_replace('/(?<=[.!?])\s+(?=[A-Z0-9])/', "\n", $rawInstructions);
                } else {
                    $formattedInstructions = $rawInstructions;
                }

                $spRecipe = (object) [
                    'id' => null,
                    'title' => $item['title'],
                    'image' => $item['image'] ?? null,
                    'description' => $item['description'] ?? 'Resep dari Spoonacular API',
                    'cooking_time_minutes' => (int) ($item['cooking_time_minutes'] ?? 30),
                    'instructions' => $formattedInstructions, // Gunakan yang sudah diformat
                    'match_count' => $matchCount,
                    'match_percentage' => $percentage,
                    'match_status' => ($percentage == 100) ? 'Lengkap' : 'Kurang bahan',
                    'matched_ingredients' => $matchedArr,
                    'missing_ingredients' => $missingArr,
                    'source' => 'spoonacular',
                ];

                $spoonacularResults[] = $spRecipe;
            }
        } catch (\Throwable $e) {
            // Abaikan jika error
        }

        $results = array_merge($dbResults, $aiResults, $spoonacularResults);

        return view('recipes.search_results', compact('results', 'inputIngredients', 'aiError'));
    }

    public function show($id)
    {
        $recipe = Recipe::with('ingredients')->findOrFail($id);
        return view('recipes.show', compact('recipe'));
    }

    public function saveAiRecipe(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|string',
            'description' => 'nullable|string',
            'cooking_time_minutes' => 'nullable|integer',
            'instructions' => 'required|string',
            'ingredients' => 'required|array',
        ]);

        $rawInstructions = $validated['instructions'];
        if (!str_contains($rawInstructions, "\n")) {
            $formattedInstructions = preg_replace('/(?<=[.!?])\s+(?=[A-Z0-9])/', "\n", $rawInstructions);
        } else {
            $formattedInstructions = $rawInstructions;
        }

        DB::beginTransaction();
        try {
            $recipe = Recipe::create([
                'title' => $validated['title'],
                'image' => $validated['image'] ?? null,
                'description' => $validated['description'] ?? '',
                'cooking_time_minutes' => $validated['cooking_time_minutes'] ?? 30,
                'instructions' => $formattedInstructions,
            ]);

            foreach ($validated['ingredients'] as $ingData) {
                $amount = 'Secukupnya';
                $name = '';

                $decoded = json_decode($ingData, true);
                if (is_array($decoded)) {
                    $name = $decoded['name'] ?? $ingData;
                    $amount = $decoded['amount'] ?? 'Secukupnya';
                } else {
                    $name = $ingData;
                }

                if (empty(trim($name))) {
                    continue;
                }

                $ingredient = Ingredient::firstOrCreate([
                    'name' => trim($name)
                ]);

                $recipe->ingredients()->attach($ingredient->id, [
                    'amount' => $amount
                ]);
            }

            DB::commit();

            return redirect()->route('recipes.show', $recipe->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan resep.');
        }
    }
}
