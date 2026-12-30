<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') | CalMathics</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|sora:500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/time-admin.css') }}">

    <style>
        :root {
            --navy-950: #060D20;
            --navy-900: #0A1530;
            --blue: #4567B7;
            --blue-600: #34549E;
            --blue-bright: #6D8FE8;
            --blue-soft: #EEF3FF;
            --gold: #D4A72C;
            --gold-bright: #F2CA62;
            --ink: #0B1533;
            --muted: #5D6B8A;
            --line: #E3E8F1;
            --surface: #F6F8FC;
            --white: #FFFFFF;
            --success: #14624A;
            --success-bg: #EAF8F1;
            --success-line: #B9E4CF;
            --danger: #8A2C1D;
            --danger-bg: #FFF4F1;
            --danger-line: #F3C9C2;
            --warning: #8A5A08;
            --warning-bg: #FFF8E4;
            --warning-line: #F3E3B4;
            --shadow: 0 24px 50px -34px rgba(9, 20, 45, 0.35);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--surface);
            color: var(--ink);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.18; letter-spacing: -0.03em; }
        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        /* TOP BAR */
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(6, 13, 32, 0.96);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .admin-topbar-inner {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
            min-height: 70px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .admin-brand { display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .admin-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 10px 22px -10px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
            flex-shrink: 0;
        }
        .admin-brand-name { font-family: 'Sora', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.02em; color: #fff; }
        .admin-brand-name .gold { color: var(--gold-bright); }
        .admin-tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid rgba(242, 202, 98, 0.35);
            background: rgba(242, 202, 98, 0.12);
            color: var(--gold-bright);
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .admin-nav { display: flex; align-items: center; gap: 4px; margin-left: auto; }
        .admin-nav a {
            padding: 9px 13px;
            border-radius: 9px;
            color: #C3CEE5;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease;
            white-space: nowrap;
        }
        .admin-nav a:hover { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .admin-nav a.is-active { color: #fff; background: rgba(255, 255, 255, 0.1); }

        .admin-user { display: flex; align-items: center; gap: 9px; margin-left: 8px; }
        .admin-user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .admin-user-name { max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #DCE5F7; font-size: 12.5px; font-weight: 600; }
        .admin-logout {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent;
            color: #C3CEE5;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .admin-logout:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .admin-menu-toggle {
            display: none;
            margin-left: auto;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            cursor: pointer;
            place-items: center;
        }

        /* PAGE */
        .admin-main { min-height: calc(100vh - 70px); }
        .admin-page { width: 100%; max-width: 1240px; margin: 0 auto; padding: 32px 24px 56px; }
        .admin-page-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .admin-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--blue-600);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .admin-eyebrow::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }
        .admin-title { font-size: clamp(26px, 3vw, 34px); font-weight: 700; }
        .admin-subtitle { margin-top: 6px; color: var(--muted); font-size: 13.5px; max-width: 760px; }
        .admin-actions { display: flex; flex-wrap: wrap; gap: 9px; }

        /* BUTTONS */
        .admin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .admin-btn:hover { transform: translateY(-1px); }
        .admin-btn--primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 14px 28px -16px rgba(69, 103, 183, 0.95); }
        .admin-btn--gold { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; box-shadow: 0 14px 28px -16px rgba(212, 167, 44, 0.9); }
        .admin-btn--outline { background: #fff; border-color: #C9D3E6; color: var(--blue-600); }
        .admin-btn--outline:hover { background: var(--blue-soft); border-color: #B9C8EA; }
        .admin-btn--danger { background: var(--danger-bg); border-color: var(--danger-line); color: var(--danger); }
        .admin-btn--small { padding: 7px 10px; border-radius: 8px; font-size: 11.5px; }

        /* CARDS + STATS */
        .admin-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: var(--shadow); }
        .admin-card + .admin-card { margin-top: 20px; }
        .admin-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 20px; border-bottom: 1px solid var(--line); }
        .admin-card-title { font-size: 17px; font-weight: 700; }
        .admin-card-body { padding: 20px; }
        .admin-card-link { color: var(--blue-600); font-size: 12.5px; font-weight: 700; }
        .admin-card-link:hover { color: var(--blue); }

        .admin-stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
        .admin-stat {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 17px 18px;
            box-shadow: 0 16px 34px -32px rgba(9, 20, 45, 0.45);
        }
        .admin-stat::before { content: ''; position: absolute; inset: 0 auto 0 0; width: 3px; background: linear-gradient(180deg, var(--blue-bright), var(--blue)); }
        .admin-stat--gold::before { background: linear-gradient(180deg, var(--gold-bright), var(--gold)); }
        .admin-stat-label { color: var(--muted); font-size: 11.5px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; }
        .admin-stat-value { margin-top: 6px; font-family: 'Sora', sans-serif; font-size: 27px; font-weight: 700; letter-spacing: -0.03em; }
        .admin-stat-value--gold { color: var(--gold); }
        .admin-stat-value--blue { color: var(--blue-600); }
        .admin-stat-note { margin-top: 2px; color: var(--muted); font-size: 11.5px; }

        /* FILTERS */
        .admin-filter-grid { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr) auto; gap: 12px; align-items: end; }
        .admin-field label { display: block; margin-bottom: 6px; color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; }
        .admin-field input,
        .admin-field select {
            width: 100%;
            min-height: 44px;
            padding: 0 12px;
            border: 1px solid #CFD8E8;
            border-radius: 9px;
            background: #FBFCFE;
            color: var(--ink);
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .admin-field input:focus,
        .admin-field select:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }
        .admin-filter-foot { margin-top: 10px; }

        /* TABLE */
        .admin-table-wrap { overflow-x: auto; }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th,
        .admin-table td { padding: 12px 14px; text-align: left; font-size: 13px; border-bottom: 1px solid #EDF1F8; vertical-align: middle; }
        .admin-table th { background: #F8FAFF; color: #5D6B8A; font-size: 10.5px; font-weight: 800; letter-spacing: 0.07em; text-transform: uppercase; white-space: nowrap; }
        .admin-table tbody tr:hover { background: #F8FAFF; }
        .admin-table tbody tr:last-child td { border-bottom: 0; }
        .admin-row-link { color: var(--blue-600); font-weight: 700; }
        .admin-row-link:hover { color: var(--blue); text-decoration: underline; }
        .admin-muted { color: var(--muted); font-size: 12px; }
        .admin-empty { padding: 34px 18px; text-align: center; color: var(--muted); font-size: 13px; }

        /* BADGES */
        .admin-badge { display: inline-flex; align-items: center; padding: 4px 9px; border-radius: 999px; font-size: 10.5px; font-weight: 800; letter-spacing: 0.03em; white-space: nowrap; }
        .admin-badge--success { background: var(--success-bg); border: 1px solid var(--success-line); color: var(--success); }
        .admin-badge--warning { background: var(--warning-bg); border: 1px solid var(--warning-line); color: var(--warning); }
        .admin-badge--info { background: var(--blue-soft); border: 1px solid #DCE6FB; color: var(--blue-600); }
        .admin-badge--danger { background: var(--danger-bg); border: 1px solid var(--danger-line); color: var(--danger); }
        .admin-badge--neutral { background: #F3F5F9; border: 1px solid var(--line); color: var(--muted); }

        /* PEER LEARNING */
        .admin-subnav {
            display: flex; flex-wrap: wrap; gap: 5px;
            margin-bottom: 20px; padding: 6px;
            background: #fff; border: 1px solid var(--line); border-radius: 12px;
        }
        .admin-subnav a {
            padding: 8px 12px; border-radius: 8px;
            color: var(--muted); font-size: 12.5px; font-weight: 700;
        }
        .admin-subnav a:hover { background: var(--blue-soft); color: var(--blue-600); }
        .admin-subnav a.is-active { background: var(--navy-950); color: #fff; }

        .admin-two-col { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        .admin-inline-form { display: flex; flex-wrap: wrap; align-items: end; gap: 8px; }
        .admin-inline-form .admin-field { min-width: 150px; flex: 1 1 150px; }
        .admin-inline-form .admin-field input,
        .admin-inline-form .admin-field select { min-height: 38px; font-size: 12.5px; }
        .admin-actions-cell { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .admin-actions-cell form { margin: 0; }
        .admin-check { display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 600; color: var(--ink); padding-top: 8px; }
        .admin-check input { accent-color: var(--blue); }
        .admin-mini-title { font-size: 11px; font-weight: 800; letter-spacing: 0.07em; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
        .admin-note { padding: 11px 13px; border-radius: 9px; background: var(--blue-soft); border: 1px solid #DCE6FB; color: #2C4472; font-size: 12.5px; line-height: 1.65; }
        .admin-note--gold { background: #FFF9E8; border-color: #F3E3B4; color: #6B4A08; }
        .admin-pill { display: inline-flex; align-items: center; padding: 3px 8px; border-radius: 999px; font-size: 10px; font-weight: 800; background: #F3F5F9; border: 1px solid var(--line); color: var(--muted); }

        /* DETAILS */
        .admin-detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 26px; }
        .admin-detail { padding-bottom: 13px; border-bottom: 1px solid #EDF1F8; }
        .admin-detail-label { color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: 0.07em; text-transform: uppercase; margin-bottom: 4px; }
        .admin-detail-value { color: var(--ink); font-size: 13.5px; font-weight: 600; overflow-wrap: anywhere; }
        .admin-detail-value--large { font-family: 'Sora', sans-serif; font-size: 22px; font-weight: 700; color: var(--gold); }
        .admin-detail-value--muted { color: var(--muted); font-weight: 500; }

        /* ALERTS + MISC */
        .admin-alert { padding: 12px 15px; border-radius: 11px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
        .admin-alert--success { background: var(--success-bg); border: 1px solid var(--success-line); color: var(--success); }
        .admin-alert--danger { background: var(--danger-bg); border: 1px solid var(--danger-line); color: var(--danger); }
        .admin-back { margin-bottom: 16px; }
        .admin-actions-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        .admin-form-row { display: flex; flex-wrap: wrap; align-items: end; gap: 12px; }
        .admin-form-row .admin-field { min-width: 200px; }

        /* PAGINATION */
        .admin-pagination { margin-top: 22px; }
        .admin-pagination nav { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px; }
        .admin-pagination a,
        .admin-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            min-height: 34px;
            padding: 0 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            color: var(--ink);
            font-size: 12.5px;
            font-weight: 600;
        }
        .admin-pagination a:hover { border-color: #C9D3E6; background: var(--blue-soft); }
        .admin-pagination .active span,
        .admin-pagination span[aria-current="page"],
        .admin-pagination span.is-current { background: var(--blue); border-color: var(--blue); color: #fff; }
        .admin-pagination span.is-disabled { color: #AAB5C8; background: #F8FAFF; }
        .admin-pagination svg { width: 14px; height: 14px; }

        @media (max-width: 1000px) {
            .admin-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-filter-grid { grid-template-columns: 1fr 1fr; }
            .admin-menu-toggle { display: grid; }
            .admin-nav {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                padding: 14px 20px 18px;
                background: #0A1530;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 24px 40px -24px rgba(0, 0, 0, 0.75);
            }
            .admin-topbar.is-open .admin-nav { display: flex; }
            .admin-nav a { padding: 10px 12px; }
            .admin-user { margin-left: 0; flex-wrap: wrap; }
        }

        @media (max-width: 700px) {
            .admin-topbar-inner { padding: 0 16px; min-height: 64px; gap: 12px; }
            .admin-brand-name { font-size: 17px; }
            .admin-user-name { display: none; }
            .admin-page { padding: 22px 16px 42px; }
            .admin-stat-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .admin-stat { padding: 14px; }
            .admin-stat-value { font-size: 23px; }
            .admin-filter-grid { grid-template-columns: 1fr; }
            .admin-detail-grid { grid-template-columns: 1fr; }
            .admin-two-col { grid-template-columns: 1fr; }
            .admin-card-head { padding: 15px 16px; }
            .admin-card-body { padding: 16px; }
            .admin-actions { width: 100%; }
            .admin-actions .admin-btn { flex: 1 1 auto; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>

    @stack('styles')
    @include('components.mobile-styles')
</head>
<body>
    <header class="admin-topbar" id="adminTopbar">
        <div class="admin-topbar-inner">
            <a href="{{ auth()->user()?->role === 'admin' ? route('admin.dashboard') : route('admin.time.dashboard') }}" class="admin-brand" aria-label="CalMathics Admin dashboard">
                <span class="admin-brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="admin-brand-name">Cal<span class="gold">Mathics</span></span>
                <span class="admin-tag">Admin</span>
            </a>

            <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Toggle admin navigation" aria-expanded="false" aria-controls="adminNav">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>
            </button>

            <nav class="admin-nav" id="adminNav" aria-label="Admin navigation">
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users*') ? 'is-active' : '' }}">Users</a>
                    <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'is-active' : '' }}">Orders</a>
                    <a href="{{ route('admin.peer.dashboard') }}" class="{{ request()->routeIs('admin.peer*') ? 'is-active' : '' }}">Peer Learning</a>
                @endif
                @if(auth()->user()?->isTimeManager())
                    <a href="{{ route('admin.time.dashboard') }}" class="{{ request()->routeIs('admin.time*') ? 'is-active' : '' }}">TiME</a>
                @endif
                <a href="{{ url('/') }}" target="_blank" rel="noopener">View site</a>
            </nav>

            <div class="admin-user">
                <span class="admin-user-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <span class="admin-user-name">{{ auth()->user()->name ?? 'Admin' }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="admin-logout">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="admin-main">
        @yield('content')
    </main>

    <script>
        (function () {
            var topbar = document.getElementById('adminTopbar');
            var toggle = document.getElementById('adminMenuToggle');

            if (topbar && toggle) {
                toggle.addEventListener('click', function () {
                    var open = topbar.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>

    <script src="{{ asset('js/time-validation.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
