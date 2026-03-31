@extends('layouts.app')
@section('title', __('ui.admin_dashboard_title') . ' — ' . __('ui.app_name'))

@section('content')
<div class="page-header">
    <h1>{{ __('ui.admin_dashboard_title') }}</h1>
    <p>{{ __('ui.admin_dashboard_subtitle') }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-icon">FM</div>
        <div class="stat-value">{{ $formationsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.formation_count') }}</div>
    </div>
    <div class="stat-card cyan">
        <div class="stat-icon">TR</div>
        <div class="stat-value">{{ $formateursCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.formateurs') }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">PT</div>
        <div class="stat-value">{{ $participantsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.participants') }}</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon">SS</div>
        <div class="stat-value">{{ $upcomingSessionsCount ?? '—' }}</div>
        <div class="stat-label">{{ __('ui.upcoming_sessions') }}</div>
    </div>
</div>

<div class="card">
    <h2>{{ __('ui.formation_management') }}</h2>
    <p style="color: var(--text-muted); font-size:.9rem;">
        {{ __('ui.formation_description') }}
    </p>
    <br>
    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
        <span style="background:rgba(37,99,235,.08); color:#1d4ed8; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(37,99,235,.16);">{{ __('ui.new_formation') }}</span>
        <a href="{{ route('admin.formations.index') }}" style="background:rgba(37,99,235,.08); color:#1d4ed8; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(37,99,235,.16); text-decoration:none;">{{ __('ui.formations') }}</a>
        <a href="{{ route('admin.categories.index') }}" style="background:rgba(20,184,166,.08); color:#0f766e; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(20,184,166,.16); text-decoration:none;">{{ __('ui.categories') }}</a>
        <span style="background:rgba(20,184,166,.08); color:#0f766e; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(20,184,166,.16);">{{ __('ui.enrollments') }}</span>
        <span style="background:rgba(16,185,129,.08); color:#047857; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(16,185,129,.16);">{{ __('ui.follow_up') }}</span>
        <span style="background:rgba(245,158,11,.08); color:#92400e; padding:.5rem 1rem; border-radius:999px; font-size:.85rem; border:1px solid rgba(245,158,11,.16);">{{ $categoriesCount ?? '—' }} {{ __('ui.categories') }}</span>
        <span style="background:rgba(99,102,241,.08); color:#1d4ed8; padding:.5rem 1rem; border-radius:8px; font-size:.85rem; border:1px solid rgba(99,102,241,.22);">{{ $publishedFormationsCount ?? '—' }} {{ __('ui.published_formations') }}</span>
        <span style="background:rgba(16,185,129,.08); color:#047857; padding:.5rem 1rem; border-radius:8px; font-size:.85rem; border:1px solid rgba(16,185,129,.22);">{{ $enrollmentsCount ?? '—' }} {{ __('ui.enrollments') }}</span>
    </div>
</div>

<div class="stats-grid" style="margin-top: 1.5rem;">
    <div class="card">
        <h2>{{ __('ui.recent_formations') }}</h2>
        <div style="overflow:auto;">
            <table style="width:100%; min-width: 680px; border-collapse: collapse;">
                <thead>
                <tr style="text-align:left; color:var(--text-muted); border-bottom:1px solid var(--border);">
                    <th style="padding:.6rem 0;">Titre</th>
                    <th style="padding:.6rem 0;">Catégorie</th>
                    <th style="padding:.6rem 0;">Statut</th>
                    <th style="padding:.6rem 0;">Prix</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentFormations ?? [] as $formation)
                    <tr style="border-bottom:1px solid rgba(148,163,184,.12);">
                        <td style="padding:.75rem 0;">{{ $formation->title_fr }}</td>
                        <td style="padding:.75rem 0; color:var(--text-muted);">{{ $formation->category?->name_fr }}</td>
                        <td style="padding:.75rem 0;">{{ ucfirst($formation->status) }}</td>
                        <td style="padding:.75rem 0;">{{ $formation->price ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="padding:1rem 0; color:var(--text-muted);">{{ __('ui.no_formations') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <h2>{{ __('ui.recent_users') }}</h2>
        <div style="display:flex; flex-direction:column; gap:.75rem;">
            @forelse($recentUsers ?? [] as $user)
                <div style="display:flex; justify-content:space-between; gap:1rem; padding:.8rem 0; border-bottom:1px solid rgba(148,163,184,.12);">
                    <div>
                        <div style="font-weight:600;">{{ $user->name }}</div>
                        <div style="font-size:.85rem; color:var(--text-muted);">{{ $user->email }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:.8rem;">{{ $user->primaryRoleLabel() }}</div>
                        <div style="font-size:.8rem; color:var(--text-muted);">{{ $user->is_active ? __('ui.active') : __('ui.inactive') }}</div>
                    </div>
                </div>
            @empty
                <div style="color:var(--text-muted);">Aucun utilisateur récent.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>{{ __('ui.upcoming_sessions') }}</h2>
    <div style="overflow:auto;">
        <table style="width:100%; min-width: 720px; border-collapse: collapse;">
            <thead>
            <tr style="text-align:left; color:var(--text-muted); border-bottom:1px solid var(--border);">
                <th style="padding:.6rem 0;">Session</th>
                <th style="padding:.6rem 0;">Formation</th>
                <th style="padding:.6rem 0;">Formateur</th>
                <th style="padding:.6rem 0;">Début</th>
            </tr>
            </thead>
            <tbody>
            @forelse($upcomingSessions ?? [] as $session)
                <tr style="border-bottom:1px solid rgba(148,163,184,.12);">
                    <td style="padding:.75rem 0;">{{ $session->title ?? 'Session' }}</td>
                    <td style="padding:.75rem 0;">{{ $session->formation?->title_fr }}</td>
                    <td style="padding:.75rem 0;">{{ $session->formateur?->name }}</td>
                    <td style="padding:.75rem 0; color:var(--text-muted);">{{ optional($session->starts_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="padding:1rem 0; color:var(--text-muted);">{{ __('ui.no_data') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>{{ __('ui.role_management') }}</h2>
    <p style="color: var(--text-muted); font-size:.9rem;">
        {{ __('ui.user_description') }}
    </p>
    <br>
    <div>
        <a href="{{ route('admin.users.index') }}" style="display:inline-block; background:rgba(245,158,11,.15); color:#fcd34d; padding:.5rem 1rem; border-radius:8px; font-size:.85rem; border:1px solid rgba(245,158,11,.3); text-decoration:none;">
            {{ __('ui.users') }}
        </a>
    </div>
</div>
@endsection
