<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Formation;

class FormationCatalogController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('name_fr')->get();
        $formations = Formation::with('category')
            ->where('status', 'published')
            ->latest('published_at')
            ->get();

        return view('formations.index', compact('categories', 'formations'));
    }
}
