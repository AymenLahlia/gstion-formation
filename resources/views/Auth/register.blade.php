@extends('layouts.app')
@section('title', __('ui.register_link') . ' — ' . __('ui.app_name'))
@section('auth', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">GF</div>
            <div>
                <div class="logo-text">{{ __('ui.app_name') }}</div>
                <div class="logo-sub">{{ __('ui.app_subtitle') }}</div>
            </div>
        </div>

        <h1 class="auth-title">{{ __('ui.register_link') }}</h1>
        <p class="auth-subtitle">{{ __('ui.app_subtitle') }}</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">{{ __('ui.name') }}</label>
                <input type="text" id="name" name="name" required
                       value="{{ old('name') }}" placeholder="Jean Dupont"
                       autocomplete="name">
            </div>
            <div class="form-group">
                <label for="email">{{ __('ui.email_label') }}</label>
                <input type="email" id="email" name="email" required
                       value="{{ old('email') }}" placeholder="vous@exemple.com"
                       autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">{{ __('ui.password_label') }}</label>
                <input type="password" id="password" name="password" required
                       placeholder="Minimum 8 caractères"
                       autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">{{ __('ui.password_label') }}</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       placeholder="Répéter le mot de passe"
                       autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary">{{ __('ui.register_link') }}</button>
        </form>

        <div class="auth-footer">
            {{ __('ui.no_account') }} <a href="{{ route('show.login') }}">{{ __('ui.login_button') }}</a>
        </div>
    </div>
</div>
@endsection
