<?php
// app/Http/Controllers/RecipeController.php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::with('category', 'reviews')->latest();
        
        // Filter by category if category parameter is present
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Filter by difficulty if difficulty parameter is present
        if ($request->has('difficulty') && $request->difficulty != '') {
            $query->where('difficulty', $request->difficulty);
        }
        
        // Search by title if search parameter is present
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        $recipes = $query->paginate(12);
        $categories = Category::all();
        
        return view('recipes.index', compact('recipes', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'prep_time' => 'required|integer|min:1|max:480',
            'cook_time' => 'required|integer|min:1|max:480',
            'servings' => 'required|integer|min:1|max:50',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|url',
        ]);

        Recipe::create($validated);

        return redirect()->route('recipes.index')
            ->with('success', 'Recipe created successfully!');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load('category', 'reviews');
        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $categories = Category::all();
        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'prep_time' => 'required|integer|min:1|max:480',
            'cook_time' => 'required|integer|min:1|max:480',
            'servings' => 'required|integer|min:1|max:50',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|url',
        ]);

        $recipe->update($validated);

        return redirect()->route('recipes.index')
            ->with('success', 'Recipe updated successfully!');
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return redirect()->route('recipes.index')
            ->with('success', 'Recipe deleted successfully!');
    }
}