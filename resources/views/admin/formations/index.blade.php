@extends('layouts.app')
@section('title', __('ui.formations') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
    <div>
        <h1>{{ __('ui.formation_management') }}</h1>
        <p>{{ __('ui.formation_description') }}</p>
    </div>
    <a href="{{ route('admin.formations.create') }}" class="btn btn-secondary" style="text-decoration:none;">{{ __('ui.new_formation') }}</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card" style="overflow:auto;">
    <table style="width:100%; border-collapse:collapse; min-width: 1100px;">
        <thead>
            <tr style="text-align:left; border-bottom:1px solid var(--border); color: var(--text-muted);">
                <th style="padding:.8rem;">{{ __('ui.image') }}</th>
                <th style="padding:.8rem;">{{ __('ui.title_fr') }}</th>
                <th style="padding:.8rem;">{{ __('ui.category') }}</th>
                <th style="padding:.8rem;">{{ __('ui.price') }}</th>
                <th style="padding:.8rem;">{{ __('ui.level') }}</th>
                <th style="padding:.8rem;">{{ __('ui.status') }}</th>
                <th style="padding:.8rem;">{{ __('ui.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($formations as $formation)
                <tr style="border-bottom:1px solid rgba(148,163,184,.15);">
                    <td style="padding:.8rem;">
                        @if($formation->imageUrl())
                            <img src="{{ $formation->imageUrl() }}" alt="" style="width:72px; height:48px; object-fit:cover; border-radius:8px;">
                        @else
                            <span style="color:var(--text-muted);">-</span>
                        @endif
                    </td>
                    <td style="padding:.8rem;">
                        <div style="font-weight:600;">{{ app()->getLocale() === 'en' ? $formation->title_en : $formation->title_fr }}</div>
                        <div style="color:var(--text-muted); font-size:.85rem;">{{ app()->getLocale() === 'en' ? $formation->title_fr : $formation->title_en }}</div>
                    </td>
                    <td style="padding:.8rem;">{{ app()->getLocale() === 'en' ? $formation->category?->name_en : $formation->category?->name_fr }}</td>
                    <td style="padding:.8rem;">{{ $formation->price ?? '-' }}</td>
                    <td style="padding:.8rem;">{{ $formation->level ?? '-' }}</td>
                    <td style="padding:.8rem;">
                        <span style="padding:.25rem .6rem; border-radius:999px; font-size:.75rem; background:{{ $formation->status === 'published' ? 'rgba(16,185,129,.16)' : ($formation->status === 'archived' ? 'rgba(245,158,11,.16)' : 'rgba(99,102,241,.16)') }}; color:{{ $formation->status === 'published' ? '#6ee7b7' : ($formation->status === 'archived' ? '#fcd34d' : '#c7d2fe') }};">
                            {{ ucfirst($formation->status) }}
                        </span>
                    </td>
                    <td style="padding:.8rem; display:flex; gap:.75rem; flex-wrap:wrap;">
                        <a href="{{ route('admin.formations.edit', $formation) }}" style="color:#c7d2fe; text-decoration:none;">{{ __('ui.edit') }}</a>
                        <button type="button" class="js-toggle-formation" data-url="{{ route('admin.formations.toggle', $formation) }}" style="background:none; border:none; color:#67e8f9; cursor:pointer; padding:0;">{{ $formation->status === 'published' ? __('ui.deactivate') : __('ui.activate') }}</button>
                        <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST" onsubmit="return confirm('{{ __('ui.delete') }} ?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:#fda4af; cursor:pointer; padding:0;">{{ __('ui.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="padding:1rem; color:var(--text-muted);">{{ __('ui.no_formations') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">
    {{ $formations->links() }}
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-toggle-formation').forEach((button) => {
    button.addEventListener('click', async () => {
        const token = document.querySelector('meta[name="csrf-token"]').content;
        const response = await fetch(button.dataset.url, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
        });

        if (response.ok) {
            window.location.reload();
        }
    });
});
</script>
@endpush
