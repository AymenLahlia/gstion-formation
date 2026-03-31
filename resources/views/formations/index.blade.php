@extends('layouts.app')
@section('title', __('ui.training_catalogue') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.training_catalogue') }}</h1>
    <p>{{ __('ui.published_formations') }} {{ __('ui.published_now') }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon">FM</div>
        <div class="stat-value">{{ $formations->count() }}</div>
        <div class="stat-label">{{ __('ui.published_formations') }}</div>
    </div>
    <div class="stat-card cyan">
        <div class="stat-icon">CT</div>
        <div class="stat-value">{{ $categories->count() }}</div>
        <div class="stat-label">{{ __('ui.active_categories') }}</div>
    </div>
</div>

<div class="card">
    <div style="display:flex; gap:.5rem; flex-wrap:wrap; margin-bottom:1rem;">
        @forelse($categories as $category)
            <span style="padding:.4rem .8rem; border:1px solid rgba(148,163,184,.18); border-radius:999px; color:var(--text-muted);">{{ app()->getLocale() === 'en' ? $category->name_en : $category->name_fr }}</span>
        @empty
            <span style="color:var(--text-muted);">{{ __('ui.no_categories') }}</span>
        @endforelse
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
        @forelse($formations as $formation)
            <div class="card" style="padding:1rem; background:rgba(15,23,42,.35);">
                @if($formation->imageUrl())
                    <img src="{{ $formation->imageUrl() }}" alt="" style="width:100%; height:160px; object-fit:cover; border-radius:12px; margin-bottom:1rem;">
                @endif
                <h2 style="margin-bottom:.35rem;">{{ app()->getLocale() === 'en' ? $formation->title_en : $formation->title_fr }}</h2>
                <p style="color:var(--text-muted); font-size:.9rem; margin-bottom:.75rem;">{{ app()->getLocale() === 'en' ? $formation->short_description_en : $formation->short_description_fr }}</p>
                <div style="display:flex; justify-content:space-between; gap:1rem; font-size:.85rem; color:var(--text-muted);">
                    <span>{{ $formation->category?->name_fr }}</span>
                    <span>{{ $formation->price ?? '-' }}</span>
                </div>
            </div>
        @empty
            <div style="color:var(--text-muted);">{{ __('ui.no_formations') }}</div>
        @endforelse
    </div>
</div>
@endsection
