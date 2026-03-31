<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Resources\CategoryResource;

class ApiCategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(
            Category::withCount('formations')->orderBy('name_fr')->get()
        );
    }
}
