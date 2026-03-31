@extends('layouts.app')
@section('title', __('ui.user_management') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.user_management') }}</h1>
    <p>{{ __('ui.user_description') }}</p>
</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:1.5rem; background:#dcfce7; color:#166534; padding:1rem; border-radius:8px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom:1.5rem; background:#fee2e2; color:#991b1b; padding:1rem; border-radius:8px;">
        {{ session('error') }}
    </div>
@endif

<div class="card" style="padding: 1.5rem;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 1.5rem;">
        <h2 style="margin:0;">{{ __('ui.users') }}</h2>
        <a href="{{ route('admin.users.create') }}" style="background:var(--primary-color, #4f46e5); color:white; padding:0.5rem 1rem; border-radius:6px; text-decoration:none;">{{ __('ui.new_user') }}</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #e5e7eb; color: var(--text-muted);">
                <th style="padding: 0.75rem;">{{ __('ui.name') }}</th>
                <th style="padding: 0.75rem;">{{ __('ui.email') }}</th>
                <th style="padding: 0.75rem;">{{ __('ui.phone') }}</th>
                <th style="padding: 0.75rem;">{{ __('ui.language') }}</th>
                <th style="padding: 0.75rem;">{{ __('ui.role') }}</th>
                <th style="padding: 0.75rem;">{{ __('ui.status') }}</th>
                <th style="padding: 0.75rem;">{{ __('ui.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr style="border-bottom: 1px solid #f3f4f6;">
                <td style="padding: 0.75rem;">{{ $user->name }}</td>
                <td style="padding: 0.75rem; color: #6b7280;">{{ $user->email }}</td>
                <td style="padding: 0.75rem; color: #6b7280;">{{ $user->telephone ?? '-' }}</td>
                <td style="padding: 0.75rem; color: #6b7280;">{{ strtoupper($user->langue ?? 'fr') }}</td>
                <td style="padding: 0.75rem;">
                    <span style="background: #e0e7ff; color: #3730a3; font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 999px;">{{ $user->primaryRoleLabel() }}</span>
                </td>
                <td style="padding: 0.75rem;">
                    @if($user->is_active)
                        <span style="background: #dcfce7; color: #166534; font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 999px;">{{ __('ui.active') }}</span>
                    @else
                        <span style="background: #fee2e2; color: #991b1b; font-size: 0.75rem; padding: 0.2rem 0.5rem; border-radius: 999px;">{{ __('ui.inactive') }}</span>
                    @endif
                </td>
                <td style="padding: 0.75rem; display: flex; gap: 0.5rem;">
                    <a href="{{ route('admin.users.edit', $user) }}" style="color: #4f46e5; text-decoration: none; font-size: 0.9rem;">{{ __('ui.edit') }}</a>
                    
                    <form action="{{ route('admin.users.toggle', $user) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" style="background:none; border:none; padding:0; cursor:pointer; font-size: 0.9rem; color: #d97706;">
                            {{ $user->is_active ? __('ui.deactivate') : __('ui.activate') }}
                        </button>
                    </form>

                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('ui.delete') }} ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none; border:none; padding:0; cursor:pointer; font-size: 0.9rem; color: #e11d48;">{{ __('ui.delete') }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 1rem;">
        {{ $users->links() }}
    </div>
</div>
@endsection
