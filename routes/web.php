<?php

use App\Http\Controllers\CuisineController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/cuisines', [CuisineController::class, 'index']);
Route::get('/cuisines/{cuisine}', [CuisineController::class, 'show']);

Route::resource('recipes', RecipeController::class);
