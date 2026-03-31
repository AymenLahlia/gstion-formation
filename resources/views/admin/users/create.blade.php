@extends('layouts.app')
@section('title', __('ui.create_user') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.create_user') }}</h1>
    <p>{{ __('ui.user_description') }}</p>
</div>

<div class="card" style="padding: 2rem; max-width: 800px; margin: 0 auto;">
    <form action="{{ route('admin.users.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
        @csrf

        <div>
            <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; border: 1px solid #d1d5db; padding: 0.75rem; border-radius: 8px;">
            @error('name')<span style="color:#ef4444; font-size:0.875rem;">{{ $message }}</span>@enderror
        </div>

        <div>
            <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; border: 1px solid #d1d5db; padding: 0.75rem; border-radius: 8px;">
            @error('email')<span style="color:#ef4444; font-size:0.875rem;">{{ $message }}</span>@enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <div style="flex: 1;">
                <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.password_label') }}</label>
                <input type="password" name="password" required style="width: 100%; border: 1px solid #d1d5db; padding: 0.75rem; border-radius: 8px;">
                @error('password')<span style="color:#ef4444; font-size:0.875rem;">{{ $message }}</span>@enderror
            </div>
            <div style="flex: 1;">
                <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.password_label') }}</label>
                <input type="password" name="password_confirmation" required style="width: 100%; border: 1px solid #d1d5db; padding: 0.75rem; border-radius: 8px;">
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <div style="flex: 1;">
                <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.phone') }}</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" style="width: 100%; border: 1px solid #d1d5db; padding: 0.75rem; border-radius: 8px;">
            </div>
            <div style="flex: 1;">
                <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.language') }}</label>
                <select name="langue" required style="width: 100%; border: 1px solid #d1d5db; padding: 0.8rem; border-radius: 8px;">
                    <option value="fr" {{ old('langue') == 'fr' ? 'selected' : '' }}>FR</option>
                    <option value="en" {{ old('langue') == 'en' ? 'selected' : '' }}>EN</option>
                </select>
            </div>
        </div>

        <div>
            <label style="font-weight: 500; display: block; margin-bottom: 0.5rem;">{{ __('ui.role') }}</label>
            <select name="role" required style="width: 100%; border: 1px solid #d1d5db; padding: 0.8rem; border-radius: 8px; background: white;">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            @error('role')<span style="color:#ef4444; font-size:0.875rem;">{{ $message }}</span>@enderror
        </div>

        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
            <label for="is_active" style="font-weight: 500; cursor: pointer;">{{ __('ui.active') }}</label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <a href="{{ route('admin.users.index') }}" style="padding: 0.75rem 1.5rem; text-decoration: none; color: #4b5563; font-weight: 500;">{{ __('ui.cancel') }}</a>
            <button type="submit" style="background: #4f46e5; color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; cursor: pointer;">
                {{ __('ui.save') }}
            </button>
        </div>
    </form>
</div>
@endsection
