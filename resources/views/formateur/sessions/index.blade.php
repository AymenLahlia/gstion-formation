@extends('layouts.app')
@section('title', __('ui.sessions') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.sessions') }}</h1>
    <p>{{ __('ui.formateur_dashboard_subtitle') }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon">SS</div>
        <div class="stat-value">{{ $sessions->count() }}</div>
        <div class="stat-label">{{ __('ui.sessions') }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">FM</div>
        <div class="stat-value">{{ $sessions->where('status', 'completed')->count() }}</div>
        <div class="stat-label">{{ __('ui.active') }}</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon">⏳</div>
        <div class="stat-value">{{ $sessions->where('starts_at', '>=', now())->count() }}</div>
        <div class="stat-label">{{ __('ui.upcoming_sessions') }}</div>
    </div>
</div>

<div class="card">
    <table style="width:100%; min-width:720px; border-collapse:collapse;">
        <thead>
            <tr style="text-align:left; border-bottom:1px solid var(--border); color:var(--text-muted);">
                <th style="padding:.75rem 0;">{{ __('ui.sessions') }}</th>
                <th style="padding:.75rem 0;">{{ __('ui.formations') }}</th>
                <th style="padding:.75rem 0;">{{ __('ui.created_at') }}</th>
                <th style="padding:.75rem 0;">Lieu</th>
                <th style="padding:.75rem 0;">{{ __('ui.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
                <tr style="border-bottom:1px solid rgba(148,163,184,.12);">
                    <td style="padding:.75rem 0;">{{ $session->title ?? 'Session' }}</td>
                    <td style="padding:.75rem 0;">{{ $session->formation?->title_fr }}</td>
                    <td style="padding:.75rem 0;">{{ optional($session->starts_at)->format('d/m/Y H:i') }}</td>
                    <td style="padding:.75rem 0;">{{ $session->location ?? '-' }}</td>
                    <td style="padding:.75rem 0;">{{ ucfirst($session->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:1rem 0; color:var(--text-muted);">{{ __('ui.no_data') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
