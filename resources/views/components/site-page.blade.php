@props([
    'title' => 'CalMathics',
    'description' => 'CalMathics — master the 991ES Plus scientific calculator for WASSCE.',
    'eyebrow' => 'CalMathics',
    'keywords' => null,
    'image' => null,
    'noindex' => false,
    'schemaType' => 'WebPage',
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }} | CalMathics</title>
    <x-seo :title="$title" :description="$description" :keywords="$keywords" :image="$image" :noindex="$noindex" :schema-type="$schemaType" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|sora:500,600,700,800&display=swap" rel="stylesheet">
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
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--surface);
            color: var(--ink);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.18; letter-spacing: -0.03em; }
        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        .skip-link {
            position: absolute; left: -9999px; top: 0; z-index: 200;
            padding: 10px 16px; border-radius: 0 0 10px 0;
            background: var(--gold); color: #231A05; font-weight: 700;
        }
        .skip-link:focus { left: 0; }

        .shell { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 24px; }

        /* NAV */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(6, 13, 32, 0.95);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nav-inner { min-height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .brand-mark {
            width: 38px; height: 38px; border-radius: 11px;
            display: grid; place-items: center; color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 12px 24px -12px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .brand-name { font-family: 'Sora', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.02em; color: #fff; }
        .brand-name .gold { color: var(--gold-bright); }

        .nav-toggle {
            display: none;
            place-items: center;
            width: 40px; height: 40px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 9px;
            background: transparent; color: #fff; cursor: pointer;
        }
        .nav-menu { display: flex; align-items: center; gap: 6px; margin-left: auto; }
        .nav-links { display: flex; align-items: center; gap: 2px; }
        .nav-links a {
            padding: 8px 9px;
            border-radius: 8px;
            color: #C6D1E7;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .nav-links a:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .nav-links a.is-active { color: #fff; background: rgba(255, 255, 255, 0.1); }
        .nav-dropdown { position: relative; }
        .nav-dropdown summary {
            list-style: none; display: inline-flex; align-items: center; gap: 5px;
            padding: 8px 9px; border-radius: 8px; color: #C6D1E7;
            font-size: 13px; font-weight: 500; cursor: pointer;
        }
        .nav-dropdown summary::-webkit-details-marker { display: none; }
        .nav-dropdown summary::after { content: '▾'; font-size: 10px; color: #8FA6C8; }
        .nav-dropdown summary:hover, .nav-dropdown[open] summary { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .nav-dropdown-menu {
            position: absolute; top: calc(100% + 8px); left: 0; min-width: 196px; z-index: 130;
            padding: 6px; border-radius: 12px; display: grid; gap: 2px;
            background: #0B1735; border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 24px 50px -24px rgba(0, 0, 0, 0.8);
        }
        .nav-dropdown-menu a { padding: 9px 11px; border-radius: 8px; }
        .nav-dropdown-menu a:hover { background: rgba(255, 255, 255, 0.09); }
        .nav-actions { display: flex; align-items: center; gap: 8px; margin-left: 10px; }
        .nav-login {
            padding: 8px 14px; border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #DDE5F5; font-size: 13px; font-weight: 600;
        }
        .nav-login:hover { background: rgba(255, 255, 255, 0.08); }
        .nav-cta {
            padding: 9px 16px; border-radius: 8px;
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05; font-size: 13px; font-weight: 800;
            box-shadow: 0 12px 24px -14px rgba(212, 167, 44, 0.9);
        }
        .nav-cta:hover { transform: translateY(-1px); }
        .user-chip { display: inline-flex; align-items: center; gap: 8px; color: #DCE5F7; font-size: 12.5px; font-weight: 600; max-width: 160px; }
        .user-chip-name { display: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .user-avatar { width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; background: rgba(255, 255, 255, 0.14); font-size: 12px; flex-shrink: 0; }
        .logout-form { margin: 0; }
        .nav-logout {
            padding: 8px 12px; border-radius: 8px; cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent; color: #C3CEE5; font-size: 12.5px; font-weight: 600;
        }
        .nav-logout:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }

        /* PAGE HEADER */
        .page-hero {
            position: relative;
            overflow: hidden;
            padding: 46px 0 50px;
            color: #fff;
            background:
                radial-gradient(760px 380px at 82% 0%, rgba(69, 103, 183, 0.45), transparent 62%),
                radial-gradient(520px 320px at 4% 100%, rgba(212, 167, 44, 0.16), transparent 62%),
                linear-gradient(180deg, #060D20 0%, #0A1530 68%, #0B1735 100%);
        }
        .page-hero::before {
            content: '';
            position: absolute; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
            mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
        }
        .page-hero-inner { position: relative; z-index: 1; max-width: 760px; }
        .page-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 12px; border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.06);
            color: #C9D6F0; font-size: 11px; font-weight: 700;
            letter-spacing: 0.12em; text-transform: uppercase;
        }
        .page-eyebrow .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--gold-bright); }
        .page-hero h1 { margin-top: 16px; font-size: clamp(30px, 4vw, 44px); letter-spacing: -0.04em; }
        .page-hero h1 .grad {
            background: linear-gradient(100deg, #8FA6E8 0%, #C7D6FF 44%, #F2CA62 100%);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .page-hero p { margin-top: 12px; color: #A9B6D2; font-size: 15.5px; max-width: 640px; line-height: 1.7; }

        /* CONTENT */
        .page-body { padding: 40px 0 64px; }
        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: 0 30px 60px -50px rgba(9, 20, 45, 0.55);
        }
        .prose h2 { font-size: 21px; margin-top: 30px; }
        .prose h2:first-child { margin-top: 0; }
        .prose h3 { font-size: 16px; margin-top: 22px; }
        .prose p { margin-top: 10px; color: #33415C; font-size: 14.5px; line-height: 1.75; }
        .prose ul, .prose ol { margin: 10px 0 0; padding-left: 20px; color: #33415C; font-size: 14.5px; line-height: 1.8; }
        .prose li { margin-top: 5px; }
        .prose a { color: var(--blue-600); font-weight: 600; text-decoration: underline; }
        .prose strong { color: var(--ink); }

        /* FOOTER */
        .site-footer { background: var(--navy-950); color: #8C9AB8; padding: 46px 0 22px; border-top: 1px solid rgba(255, 255, 255, 0.07); }
        .footer-grid { display: grid; grid-template-columns: minmax(0, 1.8fr) repeat(2, minmax(0, 1fr)); gap: 32px; }
        .footer-brand .brand-name { display: inline-block; margin-top: 10px; }
        .footer-brand p { margin-top: 10px; max-width: 320px; font-size: 13px; line-height: 1.7; }
        .footer-col h4 { color: #fff; font-size: 12px; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px; font-family: 'Inter', sans-serif; }
        .footer-col a, .footer-col button {
            display: block; margin-top: 7px; color: #A9B6D2; font-size: 13px;
            background: none; border: 0; padding: 0; cursor: pointer; text-align: left;
        }
        .footer-col a:hover, .footer-col button:hover { color: #fff; }
        .footer-bottom { margin-top: 32px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; font-size: 12px; }
        .footer-bottom strong { color: #DCE5F7; }
        .footer-cookie {
            background: none; border: 0; padding: 0; color: inherit;
            font: inherit; cursor: pointer; text-decoration: underline;
        }
        .footer-cookie:hover { color: #fff; }

        .wa-float {
            position: fixed; right: 20px; bottom: 20px; z-index: 120;
            display: inline-flex; align-items: center; gap: 9px;
            padding: 12px 18px; border-radius: 999px;
            background: #1FA855; color: #fff; font-size: 13.5px; font-weight: 700;
            box-shadow: 0 18px 40px -18px rgba(31, 168, 85, 0.9);
            transition: transform 0.2s ease;
        }
        .wa-float:hover { transform: translateY(-2px); }
        .wa-float svg { width: 20px; height: 20px; }

        @media (max-width: 1200px) {
            .nav-toggle { display: grid; }
            .nav-menu {
                display: none;
                position: absolute; top: 68px; left: 0; right: 0;
                flex-direction: column; align-items: stretch; gap: 10px;
                padding: 14px 20px 18px;
                background: rgba(6, 13, 32, 0.98);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .site-nav.nav-open .nav-menu { display: flex; }
            .nav-links { flex-direction: column; align-items: stretch; gap: 2px; }
            .nav-links a { padding: 10px 12px; }
            .nav-dropdown summary { padding: 10px 12px; }
            .nav-dropdown-menu { position: static; margin-top: 4px; box-shadow: none; background: rgba(255, 255, 255, 0.04); }
            .nav-actions { margin-left: 0; flex-wrap: wrap; }
            .user-chip { max-width: none; }
            .footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .footer-brand { grid-column: 1 / -1; }
        }
        @media (max-width: 720px) {
            .shell { padding: 0 16px; }
            .page-hero { padding: 32px 0 36px; }
            .page-body { padding: 26px 0 46px; }
            .footer-grid { grid-template-columns: minmax(0, 1fr); gap: 24px; }
            .wa-float { padding: 12px; right: 14px; bottom: 14px; }
            .wa-float span { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>
    @stack('styles')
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
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('team') }}">Our Team</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                </div>

                <div class="nav-actions">
                    @auth
                        <span class="user-chip" title="{{ auth()->user()->name }}" aria-label="Signed in as {{ auth()->user()->name }}">
                            @if(auth()->user()->avatarUrl())
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="user-avatar" style="object-fit:cover;">
                            @else
                                <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="user-chip-name">{{ auth()->user()->name }}</span>
                        </span>
                        <a href="{{ route('dashboard') }}" class="nav-login">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="nav-logout">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-login">Login</a>
                        <a href="{{ route('register') }}" class="nav-cta">Start free</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <header class="page-hero">
        <div class="shell">
            <div class="page-hero-inner">
                <span class="page-eyebrow"><span class="dot"></span> {{ $eyebrow }}</span>
                <h1>{{ $title }}</h1>
                @if ($description !== '')
                    <p>{{ $description }}</p>
                @endif
            </div>
        </div>
    </header>

    <main id="main" class="page-body">
        <div class="shell">
            {{ $slot }}
        </div>
    </main>

    <footer class="site-footer" style="padding:18px 0;">
        <div class="shell">
            <div class="footer-bottom" style="margin-top:0;padding-top:0;border-top:0;">
                <span>&copy; {{ date('Y') }} <strong>CalMathics</strong> &middot; Learn Smarter, Not Harder.</span>
                <button type="button" class="footer-cookie" data-cookie-settings>Cookie settings</button>
            </div>
        </div>
    </footer>

    <a
        href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20would%20like%20to%20know%20more."
        class="wa-float"
        target="_blank"
        rel="noopener"
        aria-label="Chat with CalMathics on WhatsApp"
    >
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.6 2 2.2 6.4 2.2 11.84c0 1.74.46 3.44 1.32 4.94L2 22l5.36-1.4a9.86 9.86 0 0 0 4.68 1.19h.01c5.43 0 9.84-4.4 9.84-9.84C21.89 6.4 17.47 2 12.04 2zm5.76 14.02c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36.19 0 .39 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.09.19-.14.31-.28.48-.14.17-.29.38-.42.51-.14.14-.28.29-.12.57.16.29.71 1.17 1.53 1.9 1.05.93 1.94 1.22 2.22 1.36.28.14.44.12.61-.07.17-.19.7-.82.89-1.1.19-.29.38-.24.64-.14.26.09 1.66.78 1.94.92.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg>
        <span>Chat on WhatsApp</span>
    </a>

    <script>
        (function () {
            var toggle = document.getElementById('nav-toggle');
            var nav = document.getElementById('site-nav');

            if (toggle && nav) {
                toggle.addEventListener('click', function () {
                    var open = nav.classList.toggle('nav-open');
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>
    @include('components.cookie-consent')
</body>
</html>
