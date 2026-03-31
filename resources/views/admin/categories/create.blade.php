@extends('layouts.app')
@section('title', __('ui.create_category') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.create_category') }}</h1>
    <p>{{ __('ui.category_description') }}</p>
</div>

<div class="card">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name_fr">{{ __('ui.title_fr') }}</label>
            <input id="name_fr" name="name_fr" value="{{ old('name_fr') }}" required>
            @error('name_fr')<div class="alert alert-error" style="margin-top:.75rem;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="name_en">{{ __('ui.title_en') }}</label>
            <input id="name_en" name="name_en" value="{{ old('name_en') }}" required>
            @error('name_en')<div class="alert alert-error" style="margin-top:.75rem;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="description">{{ __('ui.category_description') }}</label>
            <textarea id="description" name="description" rows="4" style="width:100%; padding:.7rem 1rem; background:var(--surface2); border:1px solid var(--border); border-radius:10px; color:var(--text);">{{ old('description') }}</textarea>
        </div>
        <div class="check-row">
            <input type="checkbox" id="is_active" name="is_active" value="1" checked>
            <label for="is_active">{{ __('ui.active') }}</label>
        </div>
        <div style="display:flex; justify-content:flex-end; gap:1rem;">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            <button type="submit" class="btn btn-primary" style="width:auto;">{{ __('ui.save') }}</button>
        </div>
    </form>
</div>
@endsection
