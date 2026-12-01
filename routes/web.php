<?php

use App\Http\Controllers\CuisineController;
use App\Http\Controllers\RecipeController;
use App\Models\Cuisine;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $cuisines = Cuisine::all();

    return view('home', compact('cuisines'));
});

Route::get('/cuisines', [CuisineController::class, 'index']);
Route::get('/cuisines/{cuisine}', [CuisineController::class, 'show']);

Route::resource('recipes', RecipeController::class);
