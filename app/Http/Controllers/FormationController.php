<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::with('category')->latest()->paginate(10);

        return view('admin.formations.index', compact('formations'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name_fr')->get();

        return view('admin.formations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'short_description_fr' => ['nullable', 'string'],
            'short_description_en' => ['nullable', 'string'],
            'description_fr' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('formations', 'public');
        }

        unset($validated['image']);

        Formation::create([
            ...$validated,
            'image_path' => $imagePath,
            'published_at' => $validated['published_at'] ?? null,
        ]);

        return redirect()->route('admin.formations.index')->with('success', 'Formation créée avec succès.');
    }

    public function edit(Formation $formation)
    {
        $categories = Category::where('is_active', true)->orderBy('name_fr')->get();

        return view('admin.formations.edit', compact('formation', 'categories'));
    }

    public function update(Request $request, Formation $formation)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'short_description_fr' => ['nullable', 'string'],
            'short_description_en' => ['nullable', 'string'],
            'description_fr' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('image')) {
            if ($formation->image_path) {
                Storage::disk('public')->delete($formation->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('formations', 'public');
        }

        unset($validated['image']);

        $formation->update([
            ...$validated,
            'image_path' => $validated['image_path'] ?? $formation->image_path,
            'published_at' => $validated['published_at'] ?? null,
        ]);

        return redirect()->route('admin.formations.index')->with('success', 'Formation mise à jour avec succès.');
    }

    public function destroy(Formation $formation)
    {
        if ($formation->image_path) {
            Storage::disk('public')->delete($formation->image_path);
        }

        $formation->delete();

        return redirect()->route('admin.formations.index')->with('success', 'Formation supprimée.');
    }

    public function toggleStatus(Formation $formation)
    {
        $formation->update([
            'status' => $formation->status === 'published' ? 'draft' : 'published',
            'published_at' => $formation->status === 'published' ? null : now(),
        ]);

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $formation->status,
            ]);
        }

        return back()->with('success', 'Statut de la formation mis à jour.');
    }
}
