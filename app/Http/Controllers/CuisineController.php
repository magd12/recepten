<?php

namespace App\Http\Controllers;

use App\Models\Cuisine;

class CuisineController extends Controller
{
    public function index()
    {
        $cuisines = Cuisine::withCount('recipes')->get();

        return view('cuisines.index', compact('cuisines'));
    }

    public function show(Cuisine $cuisine)
    {
        $cuisine->load('recipes');

        return view('cuisines.show', compact('cuisine'));
    }
}
