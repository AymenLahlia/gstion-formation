@extends('layouts.app')
@section('title', __('ui.participant_dashboard_title') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.participant_dashboard_title') }}</h1>
    <p>{{ __('ui.participant_dashboard_subtitle') }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon">FM</div>
        <div class="stat-value">{{ $formationsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.enrollments') }}</div>
    </div>
    <div class="stat-card cyan">
        <div class="stat-icon">PR</div>
        <div class="stat-value">{{ $averageProgress ?? '—' }}%</div>
        <div class="stat-label">{{ __('ui.progress') }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">OK</div>
        <div class="stat-value">{{ $completedCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.published') }}</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon">SS</div>
        <div class="stat-value">
            @if(!empty($nextSession))
                {{ optional($nextSession->starts_at)->format('d/m') }}
            @else
                —
            @endif
        </div>
        <div class="stat-label">{{ __('ui.next_session') }}</div>
    </div>
</div>

<div class="card">
    <h2>{{ __('ui.my_enrollments') }}</h2>
    <p style="color: var(--text-muted); font-size:.9rem;">
        {{ __('ui.participant_dashboard_subtitle') }}
    </p>
    <br>
    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
        <span style="background:rgba(37,99,235,.08); color:#1d4ed8; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(37,99,235,.16);">{{ __('ui.my_enrollments') }}</span>
        <span style="background:rgba(20,184,166,.08); color:#0f766e; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(20,184,166,.16);">{{ __('ui.my_progress') }}</span>
        <span style="background:rgba(16,185,129,.08); color:#047857; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(16,185,129,.16);">{{ __('ui.my_certificates') }}</span>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>{{ __('ui.my_enrollments') }}</h2>
    <div style="overflow:auto;">
        <table style="width:100%; min-width: 720px; border-collapse: collapse;">
            <thead>
            <tr style="text-align:left; color:var(--text-muted); border-bottom:1px solid var(--border);">
                <th style="padding:.6rem 0;">{{ __('ui.formations') }}</th>
                <th style="padding:.6rem 0;">{{ __('ui.sessions') }}</th>
                <th style="padding:.6rem 0;">{{ __('ui.role_formateur') }}</th>
                <th style="padding:.6rem 0;">{{ __('ui.progress') }}</th>
                <th style="padding:.6rem 0;">{{ __('ui.status') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse($enrollments ?? [] as $enrollment)
                <tr style="border-bottom:1px solid rgba(148,163,184,.12);">
                    <td style="padding:.75rem 0;">{{ $enrollment->formation?->title_fr }}</td>
                    <td style="padding:.75rem 0;">{{ $enrollment->trainingSession?->title ?? 'Session' }}</td>
                    <td style="padding:.75rem 0;">{{ $enrollment->trainingSession?->formateur?->name ?? '-' }}</td>
                    <td style="padding:.75rem 0;">{{ $enrollment->progress_percent }}%</td>
                    <td style="padding:.75rem 0;">{{ ucfirst($enrollment->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:1rem 0; color:var(--text-muted);">{{ __('ui.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>{{ __('ui.next_session') }}</h2>
    @if(!empty($nextSession))
        <p style="color: var(--text-muted); font-size:.95rem;">
            {{ $nextSession->title ?? 'Session' }} - {{ $nextSession->formation?->title_fr }} avec {{ $nextSession->formateur?->name }}
            le {{ optional($nextSession->starts_at)->format('d/m/Y H:i') }}.
        </p>
    @else
        <p style="color: var(--text-muted); font-size:.95rem;">{{ __('ui.no_data') }}</p>
    @endif
</div>
@endsection
