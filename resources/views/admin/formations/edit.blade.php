@extends('layouts.app')
@section('title', 'Modifier la formation')

@section('content')
<div class="page-header">
    <h1>✏️ Modifier une formation</h1>
    <p>Mettre à jour {{ $formation->title_fr }}.</p>
</div>

<div class="card">
    <form action="{{ route('admin.formations.update', $formation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select id="category_id" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $formation->category_id) == $category->id)>{{ $category->name_fr }}</option>
                @endforeach
            </select>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;">
            <div class="form-group">
                <label for="title_fr">Titre FR</label>
                <input id="title_fr" name="title_fr" value="{{ old('title_fr', $formation->title_fr) }}" required>
            </div>
            <div class="form-group">
                <label for="title_en">Titre EN</label>
                <input id="title_en" name="title_en" value="{{ old('title_en', $formation->title_en) }}" required>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;">
            <div class="form-group">
                <label for="short_description_fr">Description courte FR</label>
                <textarea id="short_description_fr" name="short_description_fr" rows="3" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('short_description_fr', $formation->short_description_fr) }}</textarea>
            </div>
            <div class="form-group">
                <label for="short_description_en">Description courte EN</label>
                <textarea id="short_description_en" name="short_description_en" rows="3" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('short_description_en', $formation->short_description_en) }}</textarea>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;">
            <div class="form-group">
                <label for="description_fr">Description complète FR</label>
                <textarea id="description_fr" name="description_fr" rows="5" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('description_fr', $formation->description_fr) }}</textarea>
            </div>
            <div class="form-group">
                <label for="description_en">Description complète EN</label>
                <textarea id="description_en" name="description_en" rows="5" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('description_en', $formation->description_en) }}</textarea>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns:repeat(4, 1fr);">
            <div class="form-group">
                <label for="price">Prix</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $formation->price) }}">
            </div>
            <div class="form-group">
                <label for="duration">Durée</label>
                <input id="duration" name="duration" value="{{ old('duration', $formation->duration) }}">
            </div>
            <div class="form-group">
                <label for="level">Niveau</label>
                <input id="level" name="level" value="{{ old('level', $formation->level) }}">
            </div>
            <div class="form-group">
                <label for="status">Statut</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', $formation->status) === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $formation->status) === 'published')>Published</option>
                    <option value="archived" @selected(old('status', $formation->status) === 'archived')>Archived</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="published_at">Date de publication</label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($formation->published_at)->format('Y-m-d\TH:i')) }}">
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input id="image" name="image" type="file" accept="image/*">
            @if($formation->imageUrl())
                <div style="margin-top:.75rem;">
                    <img src="{{ $formation->imageUrl() }}" alt="" style="width:180px; border-radius:12px;">
                </div>
            @endif
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem;">
            <a href="{{ route('admin.formations.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary" style="width:auto;">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
