<?php

namespace App\Http\Controllers;

use App\Models\Cuisine;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::with('cuisine');

        if ($request->filled('zoek')) {
            $query->where('title', 'like', '%' . $request->zoek . '%');
        }

        $recipes = $query->get();

        if ($request->ajax()) {
            return view('recipes.partials.list', compact('recipes'));
        }

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $cuisines = Cuisine::all();

        return view('recipes.create', compact('cuisines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'intro'           => 'required|string|max:1000',
            'cuisine_id'      => 'required|exists:cuisines,id',
            'prep_time'       => 'required|integer|min:1',
            'servings'        => 'required|integer|min:1',
            'cost_per_person' => 'required|numeric|min:0',
            'source'          => 'nullable|string|max:255',
        ]);

        Recipe::create([
            'title'           => $validated['title'],
            'intro'           => $validated['intro'],
            'cuisine_id'      => $validated['cuisine_id'],
            'prep_time'       => $validated['prep_time'],
            'servings'        => $validated['servings'],
            'cost_per_person' => (int) round($validated['cost_per_person'] * 100),
            'source'          => $validated['source'],
        ]);

        return redirect()->route('recipes.index')
            ->with('success', 'Recept opgeslagen');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load('cuisine', 'steps');

        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $cuisines = Cuisine::all();

        return view('recipes.edit', compact('recipe', 'cuisines'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'intro'           => 'required|string|max:1000',
            'cuisine_id'      => 'required|exists:cuisines,id',
            'prep_time'       => 'required|integer|min:1',
            'servings'        => 'required|integer|min:1',
            'cost_per_person' => 'required|numeric|min:0',
            'source'          => 'nullable|string|max:255',
        ]);

        $recipe->update([
            'title'           => $validated['title'],
            'intro'           => $validated['intro'],
            'cuisine_id'      => $validated['cuisine_id'],
            'prep_time'       => $validated['prep_time'],
            'servings'        => $validated['servings'],
            'cost_per_person' => (int) round($validated['cost_per_person'] * 100),
            'source'          => $validated['source'],
        ]);

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Recept aangepast');
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('success', 'Recept verwijderd');
    }
}
