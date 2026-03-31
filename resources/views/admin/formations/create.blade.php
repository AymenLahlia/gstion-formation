@extends('layouts.app')
@section('title', __('ui.create_formation') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.create_formation') }}</h1>
    <p>{{ __('ui.formation_description') }}</p>
</div>

<div class="card">
    <form action="{{ route('admin.formations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="category_id">{{ __('ui.category') }}</label>
            <select id="category_id" name="category_id" required>
                <option value="">{{ __('ui.choose') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name_fr }}</option>
                @endforeach
            </select>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;">
            <div class="form-group">
                <label for="title_fr">{{ __('ui.training_title_fr') }}</label>
                <input id="title_fr" name="title_fr" value="{{ old('title_fr') }}" required>
            </div>
            <div class="form-group">
                <label for="title_en">{{ __('ui.training_title_en') }}</label>
                <input id="title_en" name="title_en" value="{{ old('title_en') }}" required>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;">
            <div class="form-group">
                <label for="short_description_fr">{{ __('ui.training_short_desc_fr') }}</label>
                <textarea id="short_description_fr" name="short_description_fr" rows="3" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('short_description_fr') }}</textarea>
            </div>
            <div class="form-group">
                <label for="short_description_en">{{ __('ui.training_short_desc_en') }}</label>
                <textarea id="short_description_en" name="short_description_en" rows="3" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('short_description_en') }}</textarea>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;">
            <div class="form-group">
                <label for="description_fr">{{ __('ui.training_desc_fr') }}</label>
                <textarea id="description_fr" name="description_fr" rows="5" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('description_fr') }}</textarea>
            </div>
            <div class="form-group">
                <label for="description_en">{{ __('ui.training_desc_en') }}</label>
                <textarea id="description_en" name="description_en" rows="5" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('description_en') }}</textarea>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns:repeat(4, 1fr);">
            <div class="form-group">
                <label for="price">{{ __('ui.price') }}</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}">
            </div>
            <div class="form-group">
                <label for="duration">{{ __('ui.level') }}</label>
                <input id="duration" name="duration" value="{{ old('duration') }}">
            </div>
            <div class="form-group">
                <label for="level">{{ __('ui.level') }}</label>
                <input id="level" name="level" value="{{ old('level') }}">
            </div>
            <div class="form-group">
                <label for="status">{{ __('ui.status') }}</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>{{ __('ui.draft') }}</option>
                    <option value="published" @selected(old('status') === 'published')>{{ __('ui.published') }}</option>
                    <option value="archived" @selected(old('status') === 'archived')>{{ __('ui.archived') }}</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="published_at">{{ __('ui.created_at') }}</label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at') }}">
        </div>

        <div class="form-group">
            <label for="image">{{ __('ui.image') }}</label>
            <input id="image" name="image" type="file" accept="image/*">
        </div>

        <div style="display:flex; justify-content:flex-end; gap:1rem;">
            <a href="{{ route('admin.formations.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            <button type="submit" class="btn btn-primary" style="width:auto;">{{ __('ui.save') }}</button>
        </div>
    </form>
</div>
@endsection
