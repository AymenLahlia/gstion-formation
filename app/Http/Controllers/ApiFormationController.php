<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Resources\FormationResource;
use Illuminate\Http\Request;

class ApiFormationController extends Controller
{
    public function index(Request $request)
    {
        $query = Formation::with('category')->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return FormationResource::collection($query->get());
    }

    public function show(Formation $formation)
    {
        return new FormationResource($formation->load('category'));
    }
}
