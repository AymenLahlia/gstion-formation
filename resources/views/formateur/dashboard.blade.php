@extends('layouts.app')
@section('title', __('ui.formateur_dashboard_title') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.formateur_dashboard_title') }}</h1>
    <p>{{ __('ui.formateur_dashboard_subtitle') }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon">FM</div>
        <div class="stat-value">{{ $formationsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.formations') }}</div>
    </div>
    <div class="stat-card cyan">
        <div class="stat-icon">PT</div>
        <div class="stat-value">{{ $participantsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.participants') }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">OK</div>
        <div class="stat-value">{{ $completedSessionsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.session_count') }}</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon">PR</div>
        <div class="stat-value">{{ $averageProgress ?? '—' }}%</div>
        <div class="stat-label">{{ __('ui.progress') }}</div>
    </div>
</div>

<div class="card">
    <h2>{{ __('ui.stats') }}</h2>
    <p style="color: var(--text-muted); font-size:.9rem;">
        {{ __('ui.formateur_dashboard_subtitle') }}
    </p>
    <br>
    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
        <span style="background:rgba(37,99,235,.08); color:#1d4ed8; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(37,99,235,.16);">{{ __('ui.sessions') }}</span>
        <span style="background:rgba(20,184,166,.08); color:#0f766e; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(20,184,166,.16);">Présence</span>
        <span style="background:rgba(16,185,129,.08); color:#047857; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(16,185,129,.16);">Évaluations</span>
    </div>
</div>

<div class="stats-grid" style="margin-top: 1.5rem;">
    <div class="card">
        <h2>{{ __('ui.sessions') }}</h2>
        <div style="overflow:auto;">
            <table style="width:100%; min-width: 720px; border-collapse: collapse;">
                <thead>
                <tr style="text-align:left; color:var(--text-muted); border-bottom:1px solid var(--border);">
                    <th style="padding:.6rem 0;">Session</th>
                    <th style="padding:.6rem 0;">Formation</th>
                    <th style="padding:.6rem 0;">Début</th>
                    <th style="padding:.6rem 0;">Statut</th>
                </tr>
                </thead>
                <tbody>
                @forelse($sessions ?? [] as $session)
                    <tr style="border-bottom:1px solid rgba(148,163,184,.12);">
                        <td style="padding:.75rem 0;">{{ $session->title ?? 'Session' }}</td>
                        <td style="padding:.75rem 0;">{{ $session->formation?->title_fr }}</td>
                        <td style="padding:.75rem 0; color:var(--text-muted);">{{ optional($session->starts_at)->format('d/m/Y H:i') }}</td>
                        <td style="padding:.75rem 0;">{{ ucfirst($session->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="padding:1rem 0; color:var(--text-muted);">{{ __('ui.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <h2>{{ __('ui.recent_users') }}</h2>
        <div style="display:flex; flex-direction:column; gap:.75rem;">
            @forelse($enrollments ?? [] as $enrollment)
                <div style="display:flex; justify-content:space-between; gap:1rem; padding:.8rem 0; border-bottom:1px solid rgba(148,163,184,.12);">
                    <div>
                        <div style="font-weight:600;">{{ $enrollment->participant?->name }}</div>
                        <div style="font-size:.85rem; color:var(--text-muted);">{{ $enrollment->formation?->title_fr }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:.8rem;">{{ $enrollment->progress_percent }}%</div>
                        <div style="font-size:.8rem; color:var(--text-muted);">{{ ucfirst($enrollment->status) }}</div>
                    </div>
                </div>
            @empty
                <div style="color:var(--text-muted);">{{ __('ui.no_data') }}</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
