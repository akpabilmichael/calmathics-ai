<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#060D20">
    <meta name="description" content="CalMathics learning games: The Calculator Keyboard, Calculator Detective, Chief Examiner, Find the Key and Calculator Race. Master the 991ES Plus through WASSCE-style challenges.">

    <title>Games | CalMathics</title>

    <x-seo
        title="WASSCE Calculator Games"
        description="Play CalMathics learning games — The Calculator Keyboard, Calculator Detective, Chief Examiner, Find the Key and Calculator Race — and master the 991ES Plus through WASSCE-style challenges."
        :keywords="['WASSCE quiz games', 'calculator games Ghana', 'Calculator Detective', 'Chief Examiner game', 'Find the Key game', 'Calculator Race']"
        schema-type="WebPage"
    />

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|sora:500,600,700,800&display=swap" rel="stylesheet">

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
            --white: #fff;
            --shadow: 0 30px 60px -30px rgba(9, 20, 45, 0.3);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; background: var(--navy-950); }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ink);
            background: var(--white);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        img { max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        p { margin: 0; }
        h1, h2, h3 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.025em; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        .shell { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 28px; }
        .skip-link {
            position: absolute;
            left: 16px;
            top: -60px;
            z-index: 200;
            padding: 10px 16px;
            border-radius: 8px;
            background: var(--gold-bright);
            color: var(--ink);
            font-weight: 700;
            transition: top 0.2s ease;
        }
        .skip-link:focus { top: 12px; }
        :focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }

        /* NAV */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(6, 13, 32, 0.92);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nav-inner { display: flex; align-items: center; height: 74px; gap: 26px; }
        .brand { display: flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 10px 22px -10px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .brand-name { font-family: 'Sora', sans-serif; font-size: 20px; font-weight: 700; letter-spacing: -0.02em; color: #fff; }
        .brand-name .gold { color: var(--gold-bright); }

        .nav-menu { display: flex; align-items: center; gap: 22px; margin-left: auto; }
        .nav-links { display: flex; align-items: center; gap: 3px; }
        .nav-links a {
            padding: 9px 13px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            color: #C3CEE5;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .nav-links a:hover { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .nav-links a.is-active { color: #fff; background: rgba(255, 255, 255, 0.1); }
        .nav-dropdown { position: relative; }
        .nav-dropdown summary { list-style: none; display: inline-flex; align-items: center; gap: 5px; padding: 9px 13px; border-radius: 9px; color: #C6D1E7; font-size: 13px; font-weight: 500; cursor: pointer; }
        .nav-dropdown summary::-webkit-details-marker { display: none; }
        .nav-dropdown summary::after { content: '▾'; font-size: 10px; color: #8FA6C8; }
        .nav-dropdown summary:hover, .nav-dropdown[open] summary { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .nav-dropdown-menu { position: absolute; top: calc(100% + 8px); left: 0; min-width: 196px; z-index: 130; padding: 6px; border-radius: 12px; display: grid; gap: 2px; background: #0B1735; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 24px 50px -24px rgba(0, 0, 0, 0.8); }
        .nav-dropdown-menu a { padding: 9px 11px; border-radius: 8px; }
        .nav-dropdown-menu a:hover { background: rgba(255, 255, 255, 0.08); }

        .nav-actions { display: flex; align-items: center; gap: 9px; }
        .user-chip { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #DCE5F7; max-width: 190px; }
        .user-chip .user-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 11px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
            flex-shrink: 0;
        }
        .nav-login {
            padding: 9px 14px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #DCE5F7;
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .nav-login:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.3); }
        .nav-logout {
            padding: 9px 14px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent;
            color: #C3CEE5;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .nav-logout:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .logout-form { margin: 0; }
        .nav-toggle {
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
        .nav-toggle:hover { background: rgba(255, 255, 255, 0.1); }

        /* HERO */
        .games-hero {
            position: relative;
            overflow: hidden;
            padding: 64px 0 72px;
            color: #fff;
            background:
                radial-gradient(820px 460px at 78% 4%, rgba(69, 103, 183, 0.4), transparent 62%),
                radial-gradient(600px 360px at 6% 96%, rgba(212, 167, 44, 0.15), transparent 62%),
                linear-gradient(180deg, #060D20 0%, #0A1530 64%, #0B1735 100%);
        }
        .games-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse at 46% 40%, #000 18%, transparent 76%);
            mask-image: radial-gradient(ellipse at 46% 40%, #000 18%, transparent 76%);
        }
        .hero-copy { position: relative; z-index: 1; max-width: 720px; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 14px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: #D7E1F5;
        }
        .eyebrow .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--gold-bright); box-shadow: 0 0 0 4px rgba(242, 202, 98, 0.16); }
        .games-hero h1 { margin: 20px 0 14px; font-size: clamp(34px, 4.2vw, 52px); font-weight: 700; line-height: 1.05; letter-spacing: -0.035em; }
        .games-hero h1 .grad { background: linear-gradient(100deg, #8FA6E8 0%, #C7D6FF 44%, #F2CA62 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .games-hero p { max-width: 600px; color: #A9B6D2; font-size: 16px; line-height: 1.7; }
        .hero-meta { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 22px; color: #8FA0C2; font-size: 13px; font-weight: 500; }
        .hero-meta span { display: inline-flex; align-items: center; gap: 7px; }
        .hero-meta svg { width: 15px; height: 15px; color: var(--gold-bright); flex-shrink: 0; }

        :root {
            --success: #1B7F5A;
            --success-bg: #EAF8F1;
            --success-line: #B9E4CF;
        }

        /* SECTION */
        .games-section { padding: 54px 0 20px; }
        .section-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 14px; margin-bottom: 24px; }
        .section-head h2 { font-size: clamp(22px, 2.4vw, 28px); }
        .section-head p { margin-top: 6px; color: var(--muted); font-size: 14px; }
        .section-tag {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--blue-600);
            background: var(--blue-soft);
            border: 1px solid #DCE6FB;
            border-radius: 999px;
            padding: 6px 12px;
        }

        .games-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }

        .game-card {
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 24px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: 0 18px 40px -34px rgba(9, 20, 45, 0.45);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            overflow: hidden;
        }
        .game-card::before {
            content: '';
            position: absolute;
            inset: 0 0 auto 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-bright), var(--blue), var(--gold));
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .game-card:hover { transform: translateY(-4px); border-color: #C9D6EE; box-shadow: 0 28px 56px -34px rgba(9, 20, 45, 0.55); }
        .game-card:hover::before { opacity: 1; }

        .card-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .game-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 25px;
            background: var(--blue-soft);
            border: 1px solid #DCE6FB;
        }
        .game-card--gold .game-icon { background: #FFF8E4; border-color: #F3E3B4; }

        .status {
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            padding: 5px 10px;
            border-radius: 999px;
        }
        .status--live { color: #14624A; background: var(--success-bg); border: 1px solid var(--success-line); }
        .status--soon { color: var(--muted); background: #F3F5F9; border: 1px solid var(--line); }

        .game-card h3 { font-size: 20px; }
        .game-card > p { margin-top: 8px; color: var(--muted); font-size: 13.5px; line-height: 1.65; }
        .game-points { margin: 14px 0 20px; padding: 0; list-style: none; display: grid; gap: 7px; }
        .game-points li { position: relative; padding-left: 18px; font-size: 12.5px; color: #33415C; }
        .game-points li::before { content: ''; position: absolute; left: 0; top: 7px; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }

        .game-cta {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 18px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 14px 28px -16px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .game-cta--disabled { background: #F3F5F9; color: #8A97AE; border: 1px solid var(--line); cursor: not-allowed; box-shadow: none; }
        .game-cta:not(.game-cta--disabled):hover { transform: translateY(-1px); box-shadow: 0 20px 34px -16px rgba(69, 103, 183, 1); }
        .game-cta svg { width: 16px; height: 16px; }

        /* STEPS */
        .steps { padding: 46px 0 60px; }
        .steps-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-top: 20px; }
        .step { padding: 18px; border: 1px solid var(--line); border-radius: 14px; background: var(--surface); }
        .step-number {
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #DCE6FB;
            color: var(--blue-600);
            font-family: 'Sora', sans-serif;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .step h3 { font-size: 14.5px; }
        .step p { margin-top: 5px; font-size: 12.5px; color: var(--muted); }

        /* FOOTER */
        .site-footer { padding: 34px 0; border-top: 1px solid rgba(255, 255, 255, 0.07); background: var(--navy-950); color: #8C9AB8; }
        .footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; font-size: 12.5px; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 16px; }
        .footer-links a:hover { color: #fff; }
        .footer-cookie {
            background: none; border: 0; padding: 0; color: inherit;
            font: inherit; cursor: pointer;
        }
        .footer-cookie:hover { color: #fff; }

        /* RESPONSIVE */
        @media (max-width: 760px) {
            .games-grid { grid-template-columns: minmax(0, 1fr); }
            .steps-grid { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 860px) {
            .nav-toggle { display: grid; }
            .nav-menu {
                display: none;
                position: absolute;
                z-index: 95;
                top: 74px;
                left: 0;
                right: 0;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                padding: 14px 20px 18px;
                background: #0A1530;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 24px 40px -24px rgba(0, 0, 0, 0.75);
            }
            .site-nav.nav-open .nav-menu { display: flex; }
            .nav-links { flex-direction: column; align-items: stretch; gap: 2px; }
            .nav-links a { padding: 10px 12px; }
            .nav-dropdown summary { padding: 10px 12px; }
            .nav-dropdown-menu { position: static; margin-top: 4px; box-shadow: none; background: rgba(255, 255, 255, 0.04); }
            .nav-actions { flex-wrap: wrap; gap: 8px; }
            .user-chip { flex: 1 0 100%; max-width: none; padding-bottom: 2px; }
        }
        @media (max-width: 620px) {
            .shell { padding: 0 18px; }
            .games-hero { padding: 44px 0 52px; }
            .games-section { padding: 40px 0 12px; }
            .game-card { padding: 20px; }
            .steps { padding: 34px 0 44px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
        }
    </style>
    @include('components.mobile-styles')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <nav class="site-nav" id="site-nav">
        <div class="shell nav-inner">
            <a href="/" class="brand" aria-label="CalMathics home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="brand-name">Cal<span class="gold">Mathics</span></span>
            </a>

            <button class="nav-toggle" id="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav-menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>
            </button>

            <div class="nav-menu" id="nav-menu">
                <div class="nav-links">
                    <a href="/">Home</a>
                    <a href="{{ route('toolkit') }}">Toolkit</a>
                    <a href="{{ route('learning-resources') }}">Learning Resources</a>
                    <a href="{{ route('programs') }}">Programs</a>
                    <a href="{{ url('/about') }}">About</a>
                </div>

                <div class="nav-actions">
                    <span class="user-chip">
                        <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="user-name">{{ auth()->user()->name }}</span>
                    </span>
                    <a href="{{ route('profile') }}" class="nav-login">Profile</a>
                    <a href="{{ route('dashboard') }}" class="nav-login">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="nav-logout">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main id="main">
        <section class="games-hero">
            <div class="shell">
                <div class="hero-copy">
                    <span class="eyebrow"><span class="dot"></span> Learning games &middot; 991ES Plus</span>

                    <h1>Play your way to <span class="grad">calculator mastery</span>.</h1>

                    <p>
                        Practise real WASSCE calculator procedure through short, focused games.
                        Every round is marked instantly, with worked explanations that show
                        exactly where the marks are won and lost.
                    </p>

                    <div class="hero-meta">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18M3 12h18"></path></svg>
                            10 questions per round
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                            5&ndash;10 minutes
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            Instant marking
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="games-section">
            <div class="shell">
                <div class="section-head">
                    <div>
                        <h2>Choose a game</h2>
                        <p>Five games are live now, all built on the same WASSCE curriculum.</p>
                    </div>
                    <span class="section-tag">WASSCE aligned</span>
                </div>

                <div class="games-grid">

                    <article class="game-card">
                        <div class="card-top">
                            <span class="game-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#34549E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2.5" y="6" width="19" height="12" rx="2.5"></rect>
                                    <path d="M6 10h.01M9.5 10h.01M13 10h.01M16.5 10h.01M6 13.5h.01M9.5 13.5h.01M13 13.5h.01M16.5 13.5h.01M7.5 17h9"></path>
                                </svg>
                            </span>
                            <span class="status status--live">Live</span>
                        </div>

                        <h3>The Calculator Keyboard</h3>
                        <p>
                            Learn every key, both its primary and SHIFT function, and decode the
                            red, orange, blue and violet markings on the 991ES Plus keyboard.
                        </p>

                        <ul class="game-points">
                            <li>Primary and SHIFT key functions</li>
                            <li>Key combinations for short functions</li>
                            <li>Keyboard colour meanings</li>
                        </ul>

                        <a href="{{ route('games.key-game', ['game' => 'calculator-keyboard']) }}" class="game-cta">
                            Start learning
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </article>

                    <article class="game-card">
                        <div class="card-top">
                            <span class="game-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#34549E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="M20 20l-3.6-3.6"></path>
                                    <path d="M8.5 11h5"></path>
                                </svg>
                            </span>
                            <span class="status status--live">Live</span>
                        </div>

                        <h3>Calculator Detective</h3>
                        <p>
                            A wrong keystroke has slipped into the working. Inspect the
                            procedure, spot the mistake and prove the correct entry sequence.
                        </p>

                        <ul class="game-points">
                            <li>Diagnose real calculator errors</li>
                            <li>Fractions, powers, roots and trig</li>
                            <li>Worked feedback after every question</li>
                        </ul>

                        <a href="{{ route('games.calculator-detective') }}" class="game-cta">
                            Start investigation
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </article>

                    <article class="game-card game-card--gold">
                        <div class="card-top">
                            <span class="game-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#A97F12" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 4h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1z"></path>
                                    <rect x="4" y="6" width="16" height="15" rx="2.5"></rect>
                                    <path d="M8.5 12.5l2 2 4-4"></path>
                                </svg>
                            </span>
                            <span class="status status--live">Live</span>
                        </div>

                        <h3>Chief Examiner</h3>
                        <p>
                            Mark a student's script against the scheme. Award the marks,
                            apply WASSCE rules and defend your judgement.
                        </p>

                        <ul class="game-points">
                            <li>Judge full calculator solutions</li>
                            <li>Apply mark schemes and penalties</li>
                            <li>Build examiner-level accuracy</li>
                        </ul>

                        <a href="{{ route('games.chief-examiner') }}" class="game-cta">
                            Start examining
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </article>

                    <article class="game-card">
                        <div class="card-top">
                            <span class="game-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#34549E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="8" cy="8" r="4"></circle>
                                    <path d="M11 11l8 8"></path>
                                    <path d="M15.5 15.5l-2 2"></path>
                                    <path d="M18.5 18.5l-2 2"></path>
                                </svg>
                            </span>
                            <span class="status status--live">Live</span>
                        </div>

                        <h3>Find the Key</h3>
                        <p>
                            Work backwards from an answer to the keystrokes that produced it.
                            Reverse-engineer the calculator, one step at a time.
                        </p>

                        <ul class="game-points">
                            <li>Reason from result to procedure</li>
                            <li>Number bases and conversions</li>
                            <li>Real calculator key images</li>
                        </ul>

                        <a href="{{ route('games.key-game', ['game' => 'find-the-key']) }}" class="game-cta">
                            Start finding
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </article>

                    <article class="game-card">
                        <div class="card-top">
                            <span class="game-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#34549E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="13" r="8"></circle>
                                    <path d="M12 9v4l2.5 2"></path>
                                    <path d="M9 2.5h6"></path>
                                </svg>
                            </span>
                            <span class="status status--live">Live</span>
                        </div>

                        <h3>Calculator Race</h3>
                        <p>
                            Beat the clock through a ladder of calculator operations.
                            Speed counts, but accuracy decides the final position.
                        </p>

                        <ul class="game-points">
                            <li>Fast-paced operation drills</li>
                            <li>Personal best and streak tracking</li>
                            <li>Head-to-head challenge links</li>
                        </ul>

                        <a href="{{ route('games.key-game', ['game' => 'calculator-race']) }}" class="game-cta">
                            Start racing
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </article>

                </div>
            </div>
        </section>

        <section class="steps">
            <div class="shell">
                <div class="section-head">
                    <div>
                        <h2>How a round works</h2>
                        <p>Pick your level, play ten questions, then review the marks.</p>
                    </div>
                </div>

                <div class="steps-grid">
                    <div class="step">
                        <span class="step-number">01</span>
                        <h3>Set your level</h3>
                        <p>Choose subject, class level and difficulty so the questions match your syllabus.</p>
                    </div>
                    <div class="step">
                        <span class="step-number">02</span>
                        <h3>Play ten questions</h3>
                        <p>Each answer is marked instantly, with the correct calculator procedure shown.</p>
                    </div>
                    <div class="step">
                        <span class="step-number">03</span>
                        <h3>Review and replay</h3>
                        <p>See your final score, share a challenge link, then replay to sharpen your accuracy.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="shell footer-inner">
            <span>&copy; {{ date('Y') }} CalMathics. Built for WASSCE success.</span>
            <div class="footer-links">
                <a href="/">Home</a>
                <a href="{{ route('games.index') }}">Games</a>
                <a href="{{ route('toolkit') }}">Toolkit</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ route('legal.cookies') }}">Cookies</a>
                <button type="button" class="footer-cookie" data-cookie-settings>Cookie settings</button>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const nav = document.getElementById('site-nav');
            const toggle = document.getElementById('nav-toggle');

            if (nav && toggle) {
                toggle.addEventListener('click', function () {
                    const open = nav.classList.toggle('nav-open');

                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>
    @include('components.cookie-consent')
</body>
</html>
