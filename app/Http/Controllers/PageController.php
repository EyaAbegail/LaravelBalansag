<?php
// app/Http/Controllers/PageController.php
namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;

class PageController extends Controller
{
    public function home()
    {
        $featuredRecipes = Recipe::with('category')->latest()->take(3)->get();
        $categories = Category::withCount('recipes')->get();
        
        return view('home', compact('featuredRecipes', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}