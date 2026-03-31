@extends('layouts.app')
@section('title', __('ui.categories') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
    <div>
        <h1>{{ __('ui.category_management') }}</h1>
        <p>{{ __('ui.category_description') }}</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary" style="text-decoration:none;">{{ __('ui.new_category') }}</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card" style="overflow:auto;">
    <table style="width:100%; border-collapse:collapse; min-width: 760px;">
        <thead>
            <tr style="text-align:left; border-bottom:1px solid var(--border); color: var(--text-muted);">
                <th style="padding:.8rem;">FR</th>
                <th style="padding:.8rem;">EN</th>
                <th style="padding:.8rem;">{{ __('ui.formations') }}</th>
                <th style="padding:.8rem;">{{ __('ui.status') }}</th>
                <th style="padding:.8rem;">{{ __('ui.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr style="border-bottom:1px solid rgba(148,163,184,.15);">
                    <td style="padding:.8rem;">{{ $category->name_fr }}</td>
                    <td style="padding:.8rem;">{{ $category->name_en }}</td>
                    <td style="padding:.8rem;">{{ $category->formations_count }}</td>
                    <td style="padding:.8rem;">
                        <span style="padding:.25rem .6rem; border-radius:999px; font-size:.75rem; background:{{ $category->is_active ? 'rgba(16,185,129,.16)' : 'rgba(239,68,68,.16)' }}; color:{{ $category->is_active ? '#6ee7b7' : '#fca5a5' }};">
                            {{ $category->is_active ? __('ui.active') : __('ui.inactive') }}
                        </span>
                    </td>
                    <td style="padding:.8rem; display:flex; gap:.75rem; flex-wrap:wrap;">
                        <a href="{{ route('admin.categories.edit', $category) }}" style="color:#c7d2fe; text-decoration:none;">{{ __('ui.edit') }}</a>
                        <button type="button" class="js-toggle-category" data-url="{{ route('admin.categories.toggle', $category) }}" data-status="{{ $category->is_active ? __('ui.deactivate') : __('ui.activate') }}" style="background:none; border:none; color:#67e8f9; cursor:pointer; padding:0;">{{ $category->is_active ? __('ui.deactivate') : __('ui.activate') }}</button>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('{{ __('ui.delete') }} ?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:#fda4af; cursor:pointer; padding:0;">{{ __('ui.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:1rem; color:var(--text-muted);">{{ __('ui.no_categories') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">
    {{ $categories->links() }}
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.js-toggle-category').forEach((button) => {
    button.addEventListener('click', async () => {
        const url = button.dataset.url;
        const token = document.querySelector('meta[name="csrf-token"]').content;
        const response = await fetch(url, {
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
