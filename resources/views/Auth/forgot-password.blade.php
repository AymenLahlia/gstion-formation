@extends('layouts.app')
@section('title', __('ui.forgot_password') . ' — ' . __('ui.app_name'))
@section('auth', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">GF</div>
            <div>
                <div class="logo-text">{{ __('ui.app_name') }}</div>
                <div class="logo-sub">{{ __('ui.forgot_password') }}</div>
            </div>
        </div>

        <h1 class="auth-title">{{ __('ui.forgot_password') }}</h1>
        <p class="auth-subtitle">{{ __('ui.login_subtitle') }}</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success">
                ✅ {{ session('status') }}
                <br><small>En développement : vérifiez <code>storage/logs/laravel.log</code></small>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">{{ __('ui.email_label') }}</label>
                <input type="email" id="email" name="email" required
                       value="{{ old('email') }}" placeholder="vous@exemple.com"
                       autocomplete="email">
            </div>
            <button type="submit" class="btn btn-primary">{{ __('ui.forgot_password') }}</button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('show.login') }}">← {{ __('ui.login_title') }}</a>
        </div>
    </div>
</div>
@endsection
