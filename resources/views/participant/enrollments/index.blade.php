@extends('layouts.app')
@section('title', __('ui.enrollments') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.enrollments') }}</h1>
    <p>{{ __('ui.participant_dashboard_subtitle') }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon">FM</div>
        <div class="stat-value">{{ $enrollments->count() }}</div>
        <div class="stat-label">{{ __('ui.enrollments') }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">OK</div>
        <div class="stat-value">{{ $enrollments->where('status', 'completed')->count() }}</div>
        <div class="stat-label">{{ __('ui.active') }}</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon">PR</div>
        <div class="stat-value">{{ (int) round($enrollments->avg('progress_percent') ?? 0) }}%</div>
        <div class="stat-label">{{ __('ui.progress') }}</div>
    </div>
</div>

<div class="card">
    <table style="width:100%; min-width:720px; border-collapse:collapse;">
        <thead>
            <tr style="text-align:left; border-bottom:1px solid var(--border); color:var(--text-muted);">
                <th style="padding:.75rem 0;">{{ __('ui.formations') }}</th>
                <th style="padding:.75rem 0;">{{ __('ui.sessions') }}</th>
                <th style="padding:.75rem 0;">{{ __('ui.role_formateur') }}</th>
                <th style="padding:.75rem 0;">{{ __('ui.progress') }}</th>
                <th style="padding:.75rem 0;">{{ __('ui.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enrollments as $enrollment)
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
@endsection
