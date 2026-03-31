<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('ui.app_name') }} - {{ __('ui.app_subtitle') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.app_name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:        #2563eb;
            --primary-dark:   #1d4ed8;
            --primary-light:  #dbeafe;
            --accent:         #14b8a6;
            --success:        #16a34a;
            --warning:        #f59e0b;
            --danger:         #dc2626;
            --bg:             #f3f7fb;
            --surface:        rgba(255,255,255,.92);
            --surface2:       #eef4fb;
            --text:           #0f172a;
            --text-muted:     #64748b;
            --border:         rgba(148,163,184,.22);
            --radius:         18px;
            --shadow:         0 18px 45px rgba(15,23,42,.08);
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(37,99,235,.08), transparent 30%),
                radial-gradient(circle at top right, rgba(20,184,166,.08), transparent 24%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Navbar ─────────────────────────────── */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .85rem 2rem;
            background: rgba(255,255,255,.78);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(148,163,184,.18);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text);
            text-decoration: none;
            font-family: 'Space Grotesk', sans-serif;
        }
        .navbar-brand .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem;
            color: #fff;
            font-weight: 700;
            letter-spacing: .04em;
        }
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .badge-role {
            font-size: .7rem;
            font-weight: 600;
            padding: .25rem .65rem;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: .05em;
            background: var(--primary-light);
            color: var(--primary-dark);
        }
        .nav-user { font-size: .875rem; color: var(--text-muted); }
        .btn-logout {
            background: transparent;
            border: 1px solid rgba(148,163,184,.25);
            color: var(--text);
            padding: .4rem .9rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: .8rem;
            font-family: inherit;
            transition: all .2s;
        }
        .btn-logout:hover { border-color: var(--danger); color: var(--danger); background: rgba(220,38,38,.06); }

        /* ── Main ───────────────────────────────── */
        .main-content {
            padding: 2.5rem 2rem;
            max-width: 1280px;
            margin: 0 auto;
        }
        .app-shell {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
            padding: 2rem;
            max-width: 1440px;
            margin: 0 auto;
        }
        .sidebar {
            width: 250px;
            flex: 0 0 250px;
            background: rgba(255,255,255,.86);
            border: 1px solid rgba(148,163,184,.18);
            border-radius: var(--radius);
            padding: 1rem;
            box-shadow: var(--shadow);
            position: sticky;
            top: 88px;
        }
        .sidebar-title {
            font-size: .75rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: .85rem;
        }
        .sidebar-links {
            display: flex;
            flex-direction: column;
            gap: .45rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: .7rem .85rem;
            border-radius: 10px;
            color: var(--text);
            text-decoration: none;
            border: 1px solid transparent;
            background: rgba(255,255,255,.6);
            transition: all .2s;
            font-size: .92rem;
        }
        .sidebar-link span {
            color: var(--text-muted);
            font-size: .75rem;
        }
        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(37,99,235,.08);
            border-color: rgba(37,99,235,.18);
            color: var(--primary-dark);
        }
        .content-area {
            flex: 1 1 auto;
            min-width: 0;
            margin: 0;
            padding: 0;
            max-width: none;
        }

        /* ── Auth Card ──────────────────────────── */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(37,99,235,.12) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(20,184,166,.1) 0%, transparent 50%),
                var(--bg);
        }
        .auth-card {
            background: rgba(255,255,255,.9);
            border: 1px solid rgba(148,163,184,.18);
            border-radius: var(--radius);
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: var(--shadow);
        }
        .auth-logo {
            display: flex;
            align-items: center;
            gap: .7rem;
            margin-bottom: 1.75rem;
        }
        .auth-logo .logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem;
            color: #fff;
            font-weight: 700;
        }
        .auth-logo .logo-text {
            font-size: 1.3rem;
            font-weight: 700;
            font-family: 'Space Grotesk', sans-serif;
        }
        .auth-logo .logo-sub { font-size: .75rem; color: var(--text-muted); font-weight: 400; }

        h1.auth-title { font-size: 1.5rem; font-weight: 700; margin-bottom: .4rem; }
        p.auth-subtitle { color: var(--text-muted); font-size: .875rem; margin-bottom: 1.75rem; }

        /* ── Form Elements ──────────────────────── */
        .form-group { margin-bottom: 1.1rem; }
        .form-group label {
            display: block;
            font-size: .8rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: .4rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: .7rem 1rem;
            background: #fff;
            border: 1px solid rgba(148,163,184,.22);
            border-radius: 10px;
            color: var(--text);
            font-family: inherit;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
            appearance: none;
        }
        .form-group input::placeholder { color: var(--text-muted); }
        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
        }
        .form-group select option { background: #fff; }

        /* ── Buttons ────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .75rem 1.4rem;
            border-radius: 10px;
            font-family: inherit;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            width: 100%;
            margin-top: .5rem;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 25px rgba(37,99,235,.24); }
        .btn-secondary {
            background: rgba(255,255,255,.72);
            color: var(--text);
            border: 1px solid rgba(148,163,184,.22);
        }
        .btn-secondary:hover { background: rgba(37,99,235,.06); }

        /* ── Alerts ─────────────────────────────── */
        .alert {
            padding: .85rem 1rem;
            border-radius: 10px;
            font-size: .85rem;
            margin-bottom: 1.25rem;
            border-left: 3px solid;
        }
        .alert-error { background: rgba(239,68,68,.1); border-color: var(--danger); color: #fca5a5; }
        .alert-success { background: rgba(16,185,129,.1); border-color: var(--success); color: #6ee7b7; }
        .alert-info { background: rgba(99,102,241,.1); border-color: var(--primary); color: #a5b4fc; }

        /* ── Auth links ─────────────────────────── */
        .auth-footer {
            margin-top: 1.4rem;
            text-align: center;
            font-size: .85rem;
            color: var(--text-muted);
        }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { color: var(--accent); }

        /* ── Dashboard ──────────────────────────── */
        .page-header { margin-bottom: 2rem; }
        .page-header h1 { font-size: 1.75rem; font-weight: 700; }
        .page-header p { color: var(--text-muted); margin-top: .3rem; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: rgba(255,255,255,.9);
            border: 1px solid rgba(148,163,184,.18);
            border-radius: var(--radius);
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
        }
        .stat-card.indigo::before { background: linear-gradient(90deg, var(--primary), var(--accent)); }
        .stat-card.cyan::before { background: linear-gradient(90deg, var(--accent), #22d3ee); }
        .stat-card.green::before { background: linear-gradient(90deg, var(--success), #34d399); }
        .stat-card.amber::before { background: linear-gradient(90deg, var(--warning), #fcd34d); }
        .stat-card .stat-icon { font-size: 2rem; margin-bottom: .75rem; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { color: var(--text-muted); font-size: .8rem; margin-top: .4rem; }

        .card {
            background: rgba(255,255,255,.9);
            border: 1px solid rgba(148,163,184,.18);
            border-radius: var(--radius);
            padding: 1.75rem;
            box-shadow: var(--shadow);
        }
        .card h2 { font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem; }

        /* ── Remember me ────────────────────────── */
        .check-row {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1rem;
        }
        .check-row input[type=checkbox] { width: 16px; height: 16px; accent-color: var(--primary); }
        .check-row label { font-size: .85rem; color: var(--text-muted); margin: 0; text-transform: none; letter-spacing: 0; }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: .8rem;
            color: var(--text-muted);
            text-decoration: none;
            margin-top: .3rem;
            transition: color .2s;
        }
        .forgot-link:hover { color: var(--primary); }

        @media (max-width: 1024px) {
            .app-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                flex-basis: auto;
                position: static;
            }

            .navbar {
                padding: .85rem 1rem;
                flex-wrap: wrap;
                gap: .75rem;
            }

            .navbar-nav {
                flex-wrap: wrap;
                justify-content: flex-end;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
<nav class="navbar">
    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="navbar-brand">
        <div class="logo-icon">GF</div>
        <div>
                <div>{{ __('ui.app_name') }}</div>
        </div>
    </a>
    <div class="navbar-nav">
        <a href="{{ route('formations.catalog') }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.catalogue') }}</a>
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.dashboard') }}</a>
        @if(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'))
            <a href="{{ route('admin.users.index') }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.users') }}</a>
            <a href="{{ route('admin.categories.index') }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.categories') }}</a>
            <a href="{{ route('admin.formations.index') }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.formations') }}</a>
        @elseif(auth()->user()->hasRole('formateur'))
            <a href="{{ route('formateur.sessions') }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.sessions') }}</a>
        @elseif(auth()->user()->hasRole('participant'))
            <a href="{{ route('participant.enrollments') }}" style="color: var(--text-muted); text-decoration:none; font-size:.85rem;">{{ __('ui.enrollments') }}</a>
        @endif
        <a href="{{ route('locale.switch', 'fr') }}" style="color: var(--text-muted); text-decoration:none; font-size:.75rem;">FR</a>
        <a href="{{ route('locale.switch', 'en') }}" style="color: var(--text-muted); text-decoration:none; font-size:.75rem;">EN</a>
        <span class="nav-user">{{ auth()->user()->name }}</span>
        <span class="badge-role">{{ auth()->user()->primaryRoleLabel() }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
        <button type="submit" class="btn-logout">{{ __('ui.logout') }}</button>
    </form>
    </div>
</nav>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-title">{{ __('ui.navigation') }}</div>
        <div class="sidebar-links">
            <a class="sidebar-link {{ request()->routeIs(auth()->user()->dashboardRoute()) ? 'active' : '' }}" href="{{ route(auth()->user()->dashboardRoute()) }}">
                <strong>{{ __('ui.dashboard') }}</strong>
                <span>{{ __('ui.home') }}</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('formations.catalog') ? 'active' : '' }}" href="{{ route('formations.catalog') }}">
                <strong>{{ __('ui.catalogue') }}</strong>
                <span>{{ __('ui.public') }}</span>
            </a>
            @if(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'))
                <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <strong>{{ __('ui.admin_dashboard_title') }}</strong>
                    <span>{{ __('ui.stats') }}</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <strong>{{ __('ui.users') }}</strong>
                    <span>{{ __('ui.role') }}</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <strong>{{ __('ui.categories') }}</strong>
                    <span>{{ __('ui.follow_up') }}</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('admin.formations.*') ? 'active' : '' }}" href="{{ route('admin.formations.index') }}">
                    <strong>{{ __('ui.formations') }}</strong>
                    <span>{{ __('ui.catalogue') }}</span>
                </a>
            @elseif(auth()->user()->hasRole('formateur'))
                <a class="sidebar-link {{ request()->routeIs('formateur.dashboard') ? 'active' : '' }}" href="{{ route('formateur.dashboard') }}">
                    <strong>{{ __('ui.dashboard') }}</strong>
                    <span>{{ __('ui.stats') }}</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('formateur.sessions') ? 'active' : '' }}" href="{{ route('formateur.sessions') }}">
                    <strong>{{ __('ui.sessions') }}</strong>
                    <span>{{ __('ui.planning') }}</span>
                </a>
            @elseif(auth()->user()->hasRole('participant'))
                <a class="sidebar-link {{ request()->routeIs('participant.dashboard') ? 'active' : '' }}" href="{{ route('participant.dashboard') }}">
                    <strong>{{ __('ui.dashboard') }}</strong>
                    <span>{{ __('ui.stats') }}</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('participant.enrollments') ? 'active' : '' }}" href="{{ route('participant.enrollments') }}">
                    <strong>{{ __('ui.enrollments') }}</strong>
                    <span>{{ __('ui.follow_up') }}</span>
                </a>
            @endif
        </div>
    </aside>
    <main class="main-content content-area">
        @yield('content')
    </main>
</div>
@endauth

@hasSection('auth')
    @yield('content')
@else
    @guest
        <div class="main-content">
            @yield('content')
        </div>
    @endguest
@endif

@stack('scripts')
</body>
</html>
