<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/search', [RecipeController::class, 'search'])->name('recipes.search');
Route::post('/search', [RecipeController::class, 'search']);
Route::get('/recipe/{id}', [RecipeController::class, 'show'])->name('recipes.show');

Route::post('/recipe/save-ai', [RecipeController::class, 'saveAiRecipe'])->name('recipes.save_ai');
