@extends('layouts.app')
@section('title', __('ui.login_title') . ' — ' . __('ui.app_name'))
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

        <h1 class="auth-title">{{ __('ui.login_title') }}</h1>
        <p class="auth-subtitle">{{ __('ui.login_subtitle') }}</p>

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

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">{{ __('ui.email_label') }}</label>
                <input type="email" id="email" name="email" required
                       value="{{ old('email') }}" placeholder="you@example.com"
                       autocomplete="email">
                <a href="{{ route('password.request') }}" class="forgot-link">{{ __('ui.forgot_password') }}</a>
            </div>
            <div class="form-group">
                <label for="password">{{ __('ui.password_label') }}</label>
                <input type="password" id="password" name="password" required
                       placeholder="{{ __('ui.password_label') }}"
                       autocomplete="current-password">
            </div>
            <div class="check-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">{{ __('ui.remember_me') }}</label>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('ui.login_button') }}</button>
        </form>

        <div class="auth-footer">
            {{ __('ui.no_account') }} <a href="{{ route('show.register') }}">{{ __('ui.register_link') }}</a>
        </div>
    </div>
</div>
@endsection
