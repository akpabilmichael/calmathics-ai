@props([
    'title' => 'Peer Learning',
    'description' => 'Free academic peer mentoring for Senior High School students in Ghana.',
    'active' => '',
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">

    <title>{{ $title }} | CalMathics Peer Learning</title>

    <x-seo
        :title="$title.' | CalMathics Peer Learning'"
        :description="$description"
        :keywords="['Peer Learning Ghana', 'SHS peer mentoring', 'free academic mentoring', 'CalMathics public discussions']"
        schema-type="WebPage"
    />

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|sora:500,600,700,800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy-950: #060D20;
            --navy-900: #0A1530;
            --navy-800: #12234A;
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
            --danger: #8A2C1D;
            --danger-bg: #FFF4F1;
            --warning: #8A5A08;
            --warning-bg: #FFF8E4;
            --shadow: 0 30px 60px -40px rgba(9, 20, 45, 0.5);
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

        h1, h2, h3, h4 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.16; letter-spacing: -0.03em; }
        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        ::selection { background: rgba(69, 103, 183, 0.2); }
        :focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }

        .pl-shell { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 28px; }

        .pl-skip {
            position: absolute; left: 16px; top: -70px; z-index: 300;
            padding: 10px 16px; border-radius: 9px;
            background: var(--gold-bright); color: #231A05; font-weight: 800;
            transition: top 0.2s ease;
        }
        .pl-skip:focus { top: 12px; }

        /* Header */
        .pl-header {
            position: sticky; top: 0; z-index: 100;
            background: rgba(6, 13, 32, 0.96);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .pl-header-inner {
            min-height: 72px; display: flex; align-items: center; gap: 18px;
        }
        .pl-brand { display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .pl-brand-mark {
            width: 38px; height: 38px; border-radius: 11px;
            display: grid; place-items: center; color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 12px 24px -12px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .pl-brand-name { font-family: 'Sora', sans-serif; font-size: 19px; font-weight: 700; color: #fff; letter-spacing: -0.02em; }
        .pl-brand-name .gold { color: var(--gold-bright); }
        .pl-module-tag {
            display: inline-flex; align-items: center; padding: 4px 9px; border-radius: 999px;
            border: 1px solid rgba(242, 202, 98, 0.35);
            background: rgba(242, 202, 98, 0.12);
            color: var(--gold-bright); font-size: 9.5px; font-weight: 800;
            letter-spacing: 0.12em; text-transform: uppercase; white-space: nowrap;
        }

        .pl-nav { display: flex; align-items: center; gap: 3px; margin-left: auto; }
        .pl-nav a {
            padding: 9px 12px; border-radius: 9px;
            color: #C3CEE5; font-size: 13px; font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease;
            white-space: nowrap;
        }
        .pl-nav a:hover { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .pl-nav a.is-active { color: #fff; background: rgba(255, 255, 255, 0.1); }
        .pl-dropdown { position: relative; }
        .pl-dropdown summary { list-style: none; display: inline-flex; align-items: center; gap: 5px; padding: 9px 12px; border-radius: 9px; color: #C3CEE5; font-size: 13px; font-weight: 500; cursor: pointer; }
        .pl-dropdown summary::-webkit-details-marker { display: none; }
        .pl-dropdown summary::after { content: '▾'; font-size: 10px; color: #8FA6C8; }
        .pl-dropdown summary:hover, .pl-dropdown[open] summary { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .pl-dropdown-menu { position: absolute; top: calc(100% + 8px); left: 0; min-width: 196px; z-index: 130; padding: 6px; border-radius: 12px; display: grid; gap: 2px; background: #0B1735; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 24px 50px -24px rgba(0, 0, 0, 0.8); }
        .pl-dropdown-menu a { padding: 9px 11px; border-radius: 8px; }
        .pl-dropdown-menu a:hover { background: rgba(255, 255, 255, 0.08); }

        .pl-actions { display: flex; align-items: center; gap: 9px; margin-left: 10px; }
        .pl-signin {
            padding: 9px 14px; border-radius: 9px; border: 1px solid rgba(255, 255, 255, 0.2);
            color: #DDE5F5; font-size: 13px; font-weight: 600;
        }
        .pl-signin:hover { background: rgba(255, 255, 255, 0.08); }
        .pl-cta {
            padding: 10px 16px; border-radius: 9px;
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05; font-size: 13px; font-weight: 800;
            box-shadow: 0 12px 24px -14px rgba(212, 167, 44, 0.9);
        }
        .pl-cta:hover { transform: translateY(-1px); }

        .pl-toggle {
            display: none; margin-left: auto; width: 42px; height: 42px;
            border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.05); color: #fff; cursor: pointer;
            place-items: center;
        }

        /* Shared blocks */
        .pl-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 46px; padding: 11px 20px; border-radius: 10px;
            border: 1px solid transparent; font-size: 13.5px; font-weight: 800;
            cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .pl-btn:hover { transform: translateY(-1px); }
        .pl-btn--gold { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; box-shadow: 0 16px 30px -18px rgba(212, 167, 44, 0.95); }
        .pl-btn--blue { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 16px 30px -18px rgba(69, 103, 183, 0.95); }
        .pl-btn--outline { background: #fff; border-color: #C9D3E6; color: var(--blue-600); }
        .pl-btn--ghost { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.18); color: #fff; }
        .pl-btn--small { min-height: 38px; padding: 8px 13px; font-size: 12.5px; border-radius: 8px; }

        .pl-section { padding: 58px 0; }
        .pl-section--tight { padding: 36px 0; }
        .pl-section--white { background: #fff; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .pl-eyebrow {
            display: inline-flex; align-items: center; gap: 7px;
            color: var(--blue-600); font-size: 10.5px; font-weight: 800;
            letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 10px;
        }
        .pl-eyebrow::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }
        .pl-title { font-size: clamp(26px, 3.4vw, 38px); }
        .pl-lead { margin-top: 10px; color: var(--muted); font-size: 15px; max-width: 680px; line-height: 1.75; }

        .pl-card {
            background: #fff; border: 1px solid var(--line); border-radius: 18px;
            box-shadow: var(--shadow);
        }
        .pl-card-body { padding: 22px; }
        .pl-prose { color: #33415C; font-size: 14.5px; line-height: 1.8; }
        .pl-prose h2 { color: var(--ink); font-size: 21px; margin-top: 30px; }
        .pl-prose h2:first-child { margin-top: 0; }
        .pl-prose h3 { color: var(--ink); font-size: 16px; margin-top: 22px; }
        .pl-prose p { margin-top: 10px; }
        .pl-prose ul { margin: 10px 0 0; padding-left: 20px; }
        .pl-prose li { margin-top: 6px; }
        .pl-prose a { color: var(--blue-600); font-weight: 700; text-decoration: underline; }
        .pl-note { margin-top: 12px; padding: 12px 14px; border-radius: 11px; background: var(--blue-soft); border: 1px solid #DCE6FB; color: #2C4472; font-size: 13px; }

        /* Footer */
        .pl-footer { background: var(--navy-950); color: #8C9AB8; padding: 46px 0 24px; border-top: 1px solid rgba(255, 255, 255, 0.07); }
        .pl-footer-grid { display: grid; grid-template-columns: minmax(0, 1.8fr) repeat(2, minmax(0, 1fr)); gap: 32px; }
        .pl-footer-brand .pl-brand-name { display: inline-block; margin-top: 10px; }
        .pl-footer-brand p { margin-top: 10px; max-width: 340px; font-size: 13px; line-height: 1.75; }
        .pl-footer h4 { color: #fff; font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px; font-family: 'Inter', sans-serif; }
        .pl-footer a { display: block; margin-top: 7px; color: #A9B6D2; font-size: 13px; }
        .pl-footer a:hover { color: #fff; }
        .pl-footer-bottom {
            margin-top: 32px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; font-size: 12px;
        }
        .pl-footer-bottom strong { color: #DCE5F7; }
        .pl-motto { color: var(--gold-bright); font-weight: 700; }

        @media (max-width: 1040px) {
            .pl-toggle { display: grid; }
            .pl-nav, .pl-actions { display: none; }
            .pl-header.is-open .pl-nav,
            .pl-header.is-open .pl-actions {
                display: flex;
                position: absolute; top: 72px; left: 0; right: 0;
                flex-direction: column; align-items: stretch; gap: 6px;
                padding: 14px 20px 18px;
                background: #0A1530;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 24px 40px -24px rgba(0, 0, 0, 0.75);
            }
            .pl-header.is-open .pl-actions { top: auto; position: static; flex-direction: row; flex-wrap: wrap; padding-top: 0; border: 0; background: transparent; box-shadow: none; }
            .pl-nav a { padding: 10px 12px; }
            .pl-dropdown summary { padding: 10px 12px; }
            .pl-dropdown-menu { position: static; margin-top: 4px; box-shadow: none; background: rgba(255, 255, 255, 0.04); }
            .pl-actions { margin-left: 0; }
            .pl-footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .pl-footer-brand { grid-column: 1 / -1; }
        }

        @media (max-width: 700px) {
            .pl-shell { padding: 0 16px; }
            .pl-header-inner { min-height: 64px; gap: 12px; }
            .pl-brand-name { font-size: 17px; }
            .pl-module-tag { display: none; }
            .pl-header.is-open .pl-nav, .pl-header.is-open .pl-actions { top: 64px; }
            .pl-section { padding: 38px 0; }
            .pl-footer-grid { grid-template-columns: minmax(0, 1fr); gap: 24px; }
            .pl-btn { width: 100%; }
            .pl-footer-bottom { flex-direction: column; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>

    @include('components.mobile-styles')
    @stack('styles')
</head>
<body>
    <a class="pl-skip" href="#main">Skip to content</a>

    <header class="pl-header" id="peerPublicHeader">
        <div class="pl-shell pl-header-inner">
            <a href="{{ route('peer.landing') }}" class="pl-brand" aria-label="CalMathics Peer Learning home">
                <span class="pl-brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="pl-brand-name">Cal<span class="gold">Mathics</span></span>
                <span class="pl-module-tag">Peer Learning</span>
            </a>

            <button type="button" class="pl-toggle" id="peerPublicToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="peerPublicNav">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>
            </button>

            <nav class="pl-nav" id="peerPublicNav" aria-label="Peer Learning navigation">
                <a href="{{ route('peer.landing') }}" class="{{ $active === 'home' ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('peer.landing') }}#about" class="{{ $active === 'about' ? 'is-active' : '' }}">Why peer learning</a>
                <a href="{{ route('peer.guidelines') }}" class="{{ $active === 'guidelines' ? 'is-active' : '' }}">Safety &amp; conduct</a>
                <a href="{{ url('/') }}">CalMathics</a>
                <a href="{{ route('learning-resources') }}">Learning Resources</a>
            </nav>

            <div class="pl-actions">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.peer.dashboard') }}" class="pl-cta">Peer admin</a>
                    @else
                        @php($peerProfile = auth()->user()->peerProfile)
                        <a href="{{ $peerProfile ? route('peer.overview') : route('peer.join') }}" class="pl-cta">
                            {{ $peerProfile ? 'My peer dashboard' : 'Join Peer Learning' }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="pl-signin">Sign in</a>
                    <a href="{{ route('phone.register', ['source' => 'peer']) }}" class="pl-cta">Join free</a>
                @endauth
            </div>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="pl-footer" style="padding:18px 0;">
        <div class="pl-shell">
            <div class="pl-footer-bottom" style="margin-top:0;padding-top:0;border-top:0;">
                <span>&copy; {{ date('Y') }} <strong>CalMathics</strong> &middot; <span class="pl-motto">Learn Together. Lift Others.</span></span>
                <span><a href="{{ route('peer.guidelines') }}" style="color:#A9B6D2;">Safety &amp; conduct</a> &middot; <a href="{{ url('/') }}" style="color:#A9B6D2;">CalMathics</a></span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var header = document.getElementById('peerPublicHeader');
            var toggle = document.getElementById('peerPublicToggle');

            if (header && toggle) {
                toggle.addEventListener('click', function () {
                    var open = header.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
