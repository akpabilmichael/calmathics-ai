<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#060D20">
    <meta name="description" content="CalMathics AI solves your calculator questions from text, voice or a photo and shows the exact 991ES Plus keys to press.">

    <title>CalMathics AI | 991ES Plus Tutor</title>

    <x-seo
        title="CalMathics AI — 991ES Plus Tutor"
        description="Ask CalMathics AI your calculator question from text, voice or a photo and see the exact 991ES Plus keys to press, step by step, for WASSCE mathematics."
        :keywords="['CalMathics AI tutor', '991ES Plus help', 'calculator question solver', 'WASSCE maths help']"
        schema-type="WebPage"
    />

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|sora:500,600,700,800&display=swap" rel="stylesheet">

    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['\\(', '\\)']],
                displayMath: [['\\[', '\\]']]
            },
            svg: {
                fontCache: 'global'
            }
        };
    </script>

    <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js" async></script>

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
            --shadow: 0 24px 50px -30px rgba(9, 20, 45, 0.35);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ink);
            background: var(--surface);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        img { max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        p { margin: 0; }
        h1, h2, h3 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.025em; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        .shell { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 24px; }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        :focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }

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

        /* ============================================================
           NAVIGATION
        ============================================================ */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(6, 13, 32, 0.92);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nav-inner { display: flex; align-items: center; height: 70px; gap: 24px; }

        .brand { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 10px 22px -10px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .brand-name { font-family: 'Sora', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.02em; color: #fff; }
        .brand-name .gold { color: var(--gold-bright); }

        .nav-menu { display: flex; align-items: center; gap: 20px; margin-left: auto; }
        .nav-links { display: flex; align-items: center; gap: 2px; }
        .nav-links a {
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            color: #C3CEE5;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .nav-links a:hover { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .nav-links a.is-active { color: #fff; background: rgba(255, 255, 255, 0.1); }
        .nav-dropdown { position: relative; }
        .nav-dropdown summary { list-style: none; display: inline-flex; align-items: center; gap: 5px; padding: 8px 12px; border-radius: 9px; color: #C6D1E7; font-size: 13px; font-weight: 500; cursor: pointer; }
        .nav-dropdown summary::-webkit-details-marker { display: none; }
        .nav-dropdown summary::after { content: '▾'; font-size: 10px; color: #8FA6C8; }
        .nav-dropdown summary:hover, .nav-dropdown[open] summary { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .nav-dropdown-menu { position: absolute; top: calc(100% + 8px); left: 0; min-width: 196px; z-index: 130; padding: 6px; border-radius: 12px; display: grid; gap: 2px; background: #0B1735; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 24px 50px -24px rgba(0, 0, 0, 0.8); }
        .nav-dropdown-menu a { padding: 9px 11px; border-radius: 8px; }
        .nav-dropdown-menu a:hover { background: rgba(255, 255, 255, 0.08); }

        .nav-actions { display: flex; align-items: center; gap: 8px; }
        .nav-login {
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #DCE5F7;
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .nav-login:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.3); }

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
        .nav-logout {
            padding: 8px 13px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent;
            color: #C3CEE5;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .nav-logout:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .logout-form { margin: 0; }

        .nav-toggle {
            display: none;
            margin-left: auto;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            cursor: pointer;
            place-items: center;
        }
        .nav-toggle:hover { background: rgba(255, 255, 255, 0.1); }
        /* ============================================================
           HERO
        ============================================================ */
        .tutor-hero {
            position: relative;
            overflow: hidden;
            padding: 40px 0 44px;
            color: #fff;
            background:
                radial-gradient(760px 380px at 82% 0%, rgba(69, 103, 183, 0.42), transparent 62%),
                radial-gradient(520px 320px at 4% 100%, rgba(212, 167, 44, 0.14), transparent 62%),
                linear-gradient(180deg, #060D20 0%, #0A1530 68%, #0B1735 100%);
        }
        .tutor-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
            mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
        }
        .hero-inner { position: relative; z-index: 1; display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
        .sir-badge {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-family: 'Sora', sans-serif;
            font-size: 19px;
            font-weight: 700;
            color: #231A05;
            background: linear-gradient(145deg, #F5D274, var(--gold));
            box-shadow: 0 16px 30px -16px rgba(212, 167, 44, 0.9);
            flex-shrink: 0;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 11px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: #D7E1F5;
        }
        .eyebrow .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold-bright); box-shadow: 0 0 0 4px rgba(242, 202, 98, 0.16); }
        .tutor-hero h1 { margin: 9px 0 5px; font-size: clamp(27px, 3.4vw, 36px); font-weight: 700; letter-spacing: -0.035em; }
        .tutor-hero h1 .grad { background: linear-gradient(100deg, #8FA6E8, #C7D6FF 46%, #F2CA62); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .tutor-hero p { max-width: 560px; color: #A9B6D2; font-size: 14.5px; }

        /* ============================================================
           LAYOUT
        ============================================================ */
        .tutor-main { padding: 30px 0 54px; }
        .tutor-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 22px; align-items: start; }

        /* ============================================================
           CHAT CARD
        ============================================================ */
        .chat-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .chat-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue), var(--blue-600));
        }
        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #231A05;
            background: linear-gradient(145deg, #F5D274, var(--gold));
            flex-shrink: 0;
        }
        .chat-id { min-width: 0; }
        .chat-id strong { display: block; font-family: 'Sora', sans-serif; font-size: 15px; letter-spacing: -0.01em; }
        .chat-status { display: flex; align-items: center; gap: 6px; font-size: 11.5px; color: #D7E1F5; }
        .chat-status .live { width: 6px; height: 6px; border-radius: 50%; background: #7BE0A6; box-shadow: 0 0 0 3px rgba(123, 224, 166, 0.22); }
        .clear-btn {
            margin-left: auto;
            padding: 7px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .clear-btn:hover { background: rgba(255, 255, 255, 0.2); }
        .clear-btn:disabled { opacity: 0.5; cursor: not-allowed; }

        /* ============================================================
           MESSAGES
        ============================================================ */
        .chat-log {
            min-height: 160px;
            max-height: min(60vh, 520px);
            overflow-y: auto;
            padding: 20px 18px;
            background: linear-gradient(180deg, #FBFCFF, #F7F9FE);
            scroll-behavior: smooth;
        }
        .msg { display: flex; gap: 10px; margin-bottom: 16px; }
        .msg:last-child { margin-bottom: 0; }
        .msg--student { justify-content: flex-end; }
        .msg-avatar {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-family: 'Sora', sans-serif;
            font-size: 11px;
            font-weight: 700;
            color: #231A05;
            background: linear-gradient(145deg, #F5D274, var(--gold));
            flex-shrink: 0;
        }
        .msg-body { min-width: 0; max-width: 86%; }
        .msg--student .msg-body { max-width: 78%; }
        .msg-label { margin-bottom: 4px; font-size: 11.5px; font-weight: 700; letter-spacing: 0.02em; text-transform: uppercase; color: var(--muted); }
        .msg--student .msg-label { text-align: right; }
        .msg-text {
            padding: 11px 14px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid var(--line);
            font-size: 14.5px;
            line-height: 1.65;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            color: #17233F;
        }
        .msg--student .msg-text { background: var(--blue-soft); border-color: #D9E2FA; }
        .msg--error .msg-text { background: #FFF6F4; border-color: #F3C9C2; color: #8A2C1D; }
        .msg-sources { margin-top: 6px; font-size: 11.5px; color: var(--muted); }
        .retry-btn {
            margin-top: 9px;
            padding: 7px 13px;
            border-radius: 8px;
            border: 1px solid #C9D3E6;
            background: #fff;
            color: var(--blue-600);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .retry-btn:hover { background: var(--blue-soft); }
        .calculator-button {
            display: inline-block;
            height: 34px;
            width: auto;
            margin: 2px;
            vertical-align: middle;
            border-radius: 6px;
            border: 1px solid #D8E0EF;
            background: #fff;
        }
        .typing {
            display: inline-flex;
            gap: 5px;
            padding: 13px 15px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid var(--line);
        }
        .typing span { width: 6px; height: 6px; border-radius: 50%; background: #9AA8C4; animation: blink 1.2s infinite ease-in-out; }
        .typing span:nth-child(2) { animation-delay: 0.15s; }
        .typing span:nth-child(3) { animation-delay: 0.3s; }
        @keyframes blink {
            0%, 80%, 100% { opacity: 0.35; transform: translateY(0); }
            40% { opacity: 1; transform: translateY(-2px); }
        }

        /* ============================================================
           WELCOME
        ============================================================ */
        .welcome { padding: 6px 2px 2px; }
        .welcome h2 { font-size: 17px; color: var(--ink); }
        .welcome p { margin-top: 6px; color: var(--muted); font-size: 14px; max-width: 520px; }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .chip {
            padding: 9px 13px;
            border-radius: 10px;
            border: 1px solid #D9E2FA;
            background: #fff;
            color: var(--blue-600);
            font-size: 12.5px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }
        .chip:hover { background: var(--blue-soft); border-color: #C3D2F5; transform: translateY(-1px); }

        /* ============================================================
           COMPOSER
        ============================================================ */
        .composer { display: flex; align-items: center; gap: 8px; padding: 12px 14px; border-top: 1px solid var(--line); background: #fff; }
        .attach-btn {
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border: 1px solid #CFD8E8;
            border-radius: 10px;
            background: #F6F8FE;
            color: var(--blue-600);
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .attach-btn:hover { border-color: #B9C8EA; background: var(--blue-soft); }
        .attach-btn svg { width: 20px; height: 20px; }
        .attach-btn[data-has-image="true"] { border-color: var(--blue); background: var(--blue-soft); }
        .mic-btn {
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border: 1px solid #CFD8E8;
            border-radius: 10px;
            background: #F6F8FE;
            color: var(--blue-600);
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        .mic-btn:hover:not(:disabled) { border-color: #B9C8EA; background: var(--blue-soft); }
        .mic-btn svg { width: 20px; height: 20px; }
        .mic-btn.is-recording {
            border-color: #F3C9C2;
            background: #FFF4F1;
            color: #B42318;
            animation: mic-pulse 1.2s ease-in-out infinite;
        }
        .mic-btn:disabled { opacity: 0.55; cursor: not-allowed; }
        @keyframes mic-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(180, 35, 24, 0.18); }
            50% { box-shadow: 0 0 0 6px rgba(180, 35, 24, 0); }
        }
        .composer input[type="text"] {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #CFD8E8;
            border-radius: 10px;
            font-size: 14.5px;
            color: var(--ink);
            background: #FBFCFE;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .composer input[type="text"]::placeholder { color: #93A0B8; }
        .composer input[type="text"]:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }
        .composer button[type="submit"] {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 12px 24px -14px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }
        .composer button[type="submit"]:hover:not(:disabled) { transform: translateY(-1px); }
        .composer button[type="submit"]:disabled { opacity: 0.55; cursor: not-allowed; box-shadow: none; }
        .composer-note { min-height: 20px; padding: 0 16px 10px; font-size: 11.5px; color: var(--muted); background: #fff; }
        .image-preview {
            display: none;
            align-items: center;
            gap: 10px;
            margin: 10px 14px 0;
            padding: 8px 10px;
            border: 1px solid #D9E2FA;
            border-radius: 10px;
            background: var(--blue-soft);
            font-size: 12px;
            color: #33415C;
        }
        .image-preview.is-visible { display: flex; }
        .image-preview img { width: 46px; height: 46px; object-fit: cover; border-radius: 8px; border: 1px solid #C3D2F5; }
        .image-preview span { flex: 1; min-width: 0; }
        .image-preview button {
            border: none;
            background: transparent;
            color: #B42318;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .msg-image { display: block; width: 100%; max-width: 240px; margin-bottom: 7px; border-radius: 10px; border: 1px solid rgba(9, 20, 45, 0.12); }

        /* ============================================================
           SIDEBAR
        ============================================================ */
        .tutor-side { display: flex; flex-direction: column; gap: 16px; }
        .side-card {
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 34px -30px rgba(9, 20, 45, 0.4);
        }
        .side-card h2 { font-size: 14px; letter-spacing: -0.01em; }
        .side-card p { margin-top: 6px; font-size: 12.5px; color: var(--muted); }
        .tips { margin: 10px 0 0; padding: 0; list-style: none; display: grid; gap: 8px; }
        .tips li { position: relative; padding-left: 18px; font-size: 12.5px; color: #33415C; }
        .tips li::before { content: ''; position: absolute; left: 0; top: 7px; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }
        .side-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; font-size: 12.5px; font-weight: 700; color: var(--blue-600); }
        .side-link:hover { text-decoration: underline; }
        .side-card--dark { background: linear-gradient(160deg, var(--navy-900), #12234A); border-color: rgba(255, 255, 255, 0.1); color: #fff; }
        .side-card--dark h2 { color: #fff; }
        .side-card--dark p { color: #A9B6D2; }
        .side-card--dark .side-link { color: var(--gold-bright); }

        /* ============================================================
           FOOTER
        ============================================================ */
        .tutor-footer { border-top: 1px solid rgba(255, 255, 255, 0.07); background: var(--navy-950); color: #8C9AB8; padding: 22px 0; }
        .footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; font-size: 12.5px; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 16px; }
        .footer-links a:hover { color: #fff; }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 960px) {
            .tutor-grid { grid-template-columns: minmax(0, 1fr); }
            .tutor-side { flex-direction: row; flex-wrap: wrap; }
            .side-card { flex: 1 1 260px; }
        }
        @media (max-width: 860px) {
            .nav-toggle { display: grid; }
            .nav-menu {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                padding: 14px 20px 18px;
                background: rgba(6, 13, 32, 0.98);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .site-nav.nav-open .nav-menu { display: flex; }
            .nav-links { flex-direction: column; align-items: stretch; gap: 2px; }
            .nav-links a { padding: 10px 12px; }
            .nav-dropdown summary { padding: 10px 12px; }
            .nav-dropdown-menu { position: static; margin-top: 4px; box-shadow: none; background: rgba(255, 255, 255, 0.04); }
            .nav-actions { flex-wrap: wrap; }
            .user-chip { max-width: none; }
        }
        @media (max-width: 620px) {
            .shell { padding: 0 16px; }
            .tutor-hero { padding: 30px 0 34px; }
            .sir-badge { width: 48px; height: 48px; font-size: 16px; border-radius: 13px; }
            .tutor-main { padding: 20px 0 40px; }
            .chat-card { border-radius: 14px; }
            .chat-head { padding: 12px 14px; }
            .chat-log { max-height: 58vh; min-height: 140px; padding: 16px 12px; }
            .msg-body { max-width: 92%; }
            .msg--student .msg-body { max-width: 88%; }
            .msg-text { font-size: 14px; }
            .composer { padding: 10px; gap: 8px; }
            .composer button { padding: 12px 16px; }
            .attach-btn, .mic-btn { width: 40px; height: 40px; }
            .composer-note { padding: 0 12px 8px; }
            .calculator-button { height: 30px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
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
                    @auth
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
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <header class="tutor-hero">
        <div class="shell hero-inner">
            <div class="sir-badge" aria-hidden="true">AI</div>
            <div>
                <span class="eyebrow"><span class="dot"></span> CalMathics AI &middot; 991ES Plus specialist</span>
                <h1>Ask <span class="grad">CalMathics AI</span></h1>
                <p>Type a question, use the mic, or snap a photo of it. CalMathics AI reads it and shows the exact 991ES Plus keys to press, step by step.</p>
            </div>
        </div>
    </header>

    <main class="shell tutor-main" id="main">
        <div class="tutor-grid">
            <section class="chat-card" aria-label="Chat with Sir Akpa">
                <div class="chat-head">
                    <div class="chat-avatar" aria-hidden="true">SA</div>
                    <div class="chat-id">
                        <strong>Sir Akpa</strong>
                        <span class="chat-status"><span class="live" aria-hidden="true"></span> Online &middot; 991ES Plus tutor</span>
                    </div>
                    <button type="button" class="clear-btn" id="clearChat">Clear chat</button>
                </div>

                <div class="chat-log" id="messages" role="log" aria-live="polite" aria-relevant="additions" aria-label="Conversation with Sir Akpa"></div>

                <div class="image-preview" id="imagePreview">
                    <img id="imagePreviewThumb" alt="Selected question photo">
                    <span id="imagePreviewName">Question photo ready to send</span>
                    <button type="button" id="removeImage">Remove</button>
                </div>

                <form class="composer" id="composer">
                    <label class="sr-only" for="imageInput">Take or upload a photo of a question</label>
                    <input type="file" id="imageInput" name="image" accept="image/*" capture="environment" hidden>
                    <button type="button" class="attach-btn" id="attachBtn" title="Attach a photo of a question" aria-label="Attach a photo of a question" data-has-image="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.2a2 2 0 0 0 1.7-1l.3-.5a2 2 0 0 1 1.7-1h2.2a2 2 0 0 1 1.7 1l.3.5a2 2 0 0 0 1.7 1h1.2A2.5 2.5 0 0 1 20 8.5v8A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5z"></path>
                            <circle cx="12" cy="12.2" r="3.2"></circle>
                        </svg>
                    </button>
                    <button type="button" class="mic-btn" id="micBtn" title="Record a voice question" aria-label="Record a voice question" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="9" y="3" width="6" height="11" rx="3"></rect>
                            <path d="M5.5 11a6.5 6.5 0 0 0 13 0"></path>
                            <path d="M12 17.5V21"></path>
                            <path d="M9 21h6"></path>
                        </svg>
                    </button>
                    <label class="sr-only" for="messageInput">Ask CalMathics AI a question</label>
                    <input
                        type="text"
                        id="messageInput"
                        name="message"
                        placeholder="Type a question, use the mic, or attach a photo..."
                        autocomplete="off"
                        maxlength="2000"
                        enterkeyhint="send"
                    >
                    <button type="submit" id="sendButton">Send</button>
                </form>

                <div class="composer-note" id="composerNote" role="status" aria-live="polite"></div>
            </section>
        </div>
    </main>

    <footer class="tutor-footer">
        <div class="shell footer-inner">
            <span>&copy; {{ date('Y') }} CalMathics. Learn Smarter, Not Harder.</span>
            <div class="footer-links">
                <a href="{{ route('toolkit') }}">Toolkit</a>
                <a href="{{ route('games.index') }}">Games</a>
                <a href="{{ route('programs') }}">Programs</a>
                <a href="{{ url('/about') }}">About</a>
            </div>
        </div>
    </footer>

    <template id="welcomeTemplate">
        <div class="welcome">
            <h2>Hello, I am Sir Akpa, your CalMathics AI tutor.</h2>
            <p>How can I help with your calculator today?</p>
            <div class="chips">
                <button type="button" class="chip" data-prompt="Solve 3x² - 5x + 2 = 0 on my calculator">Solve a quadratic equation</button>
                <button type="button" class="chip" data-prompt="How do I change my calculator from degrees to radians?">Switch degrees to radians</button>
                <button type="button" class="chip" data-prompt="My answer shows as a fraction. How do I get a decimal?">Turn a fraction into a decimal</button>
                <button type="button" class="chip" data-prompt="How do I store a value and recall it later?">Store and recall a value</button>
            </div>
        </div>
    </template>

    <noscript>
        <p class="shell" style="padding: 18px 24px;">CalMathics AI needs JavaScript to chat. Please enable JavaScript and reload the page.</p>
    </noscript>

    <script>
        (function () {
            'use strict';

            const messagesEl = document.getElementById('messages');
            const input = document.getElementById('messageInput');
            const form = document.getElementById('composer');
            const sendButton = document.getElementById('sendButton');
            const note = document.getElementById('composerNote');
            const clearButton = document.getElementById('clearChat');
            const imageInput = document.getElementById('imageInput');
            const attachBtn = document.getElementById('attachBtn');
            const micBtn = document.getElementById('micBtn');
            const imagePreview = document.getElementById('imagePreview');
            const imagePreviewThumb = document.getElementById('imagePreviewThumb');
            const imagePreviewName = document.getElementById('imagePreviewName');
            const removeImageButton = document.getElementById('removeImage');

            const askUrl = @json(route('ai-tutor.ask'));
            const transcribeUrl = @json(route('ai-tutor.transcribe'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let busy = false;
            let selectedImage = null;
            let selectedImageUrl = null;
            let recording = false;
            let transcribing = false;
            let mediaRecorder = null;
            let recordingStream = null;
            let recordedChunks = [];

            function element(tag, className, text) {
                const node = document.createElement(tag);

                if (className) {
                    node.className = className;
                }

                if (text !== undefined) {
                    node.textContent = text;
                }

                return node;
            }

            function typeset(node) {
                if (!window.MathJax || !window.MathJax.typesetPromise) {
                    return;
                }

                const run = function () {
                    window.MathJax.typesetPromise([node]).catch(function () {});
                };

                if (window.MathJax.startup && window.MathJax.startup.promise) {
                    window.MathJax.startup.promise.then(run).catch(function () {});
                } else {
                    run();
                }
            }

            function scrollToEnd() {
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }

            function isSafeButtonImage(src) {
                if (typeof src !== 'string') {
                    return false;
                }

                try {
                    const url = new URL(src, window.location.origin);

                    return url.pathname.indexOf('/calculator/buttons/') !== -1
                        && url.pathname.slice(-4) === '.png';
                } catch (error) {
                    return false;
                }
            }

            function renderSegments(container, segments) {
                if (!Array.isArray(segments) || segments.length === 0) {
                    return false;
                }

                let rendered = false;

                segments.forEach(function (segment) {
                    if (!segment || typeof segment !== 'object') {
                        return;
                    }

                    if (segment.type === 'text') {
                        container.appendChild(document.createTextNode(String(segment.value || '')));
                        rendered = true;
                        return;
                    }

                    if (segment.type === 'button' && isSafeButtonImage(segment.image)) {
                        const image = document.createElement('img');

                        image.src = segment.image;
                        image.alt = (segment.label || 'Calculator') + ' button';
                        image.className = 'calculator-button';
                        image.loading = 'lazy';

                        container.appendChild(image);
                        rendered = true;
                    }
                });

                return rendered;
            }

            function appendStudentMessage(text, photoUrl) {
                const wrap = element('div', 'msg msg--student');
                const body = element('div', 'msg-body');

                if (photoUrl) {
                    const photo = document.createElement('img');
                    photo.src = photoUrl;
                    photo.alt = 'Question photo you sent';
                    photo.className = 'msg-image';
                    body.appendChild(photo);
                }

                if (text) {
                    body.appendChild(element('div', 'msg-text', text));
                }

                wrap.appendChild(body);
                messagesEl.appendChild(wrap);

                scrollToEnd();
            }

            function appendTutorMessage(payload) {
                const wrap = element('div', 'msg msg--tutor');
                const avatar = element('div', 'msg-avatar', 'SA');
                const body = element('div', 'msg-body');
                const text = element('div', 'msg-text');

                avatar.setAttribute('aria-hidden', 'true');
                body.appendChild(element('div', 'msg-label', 'Sir Akpa'));

                if (!renderSegments(text, payload.segments)) {
                    text.textContent = payload.reply || 'Sir Akpa did not return a response.';
                }

                body.appendChild(text);

                if (Array.isArray(payload.sources) && payload.sources.length > 0) {
                    const titles = payload.sources
                        .map(function (source) {
                            return source && source.title ? source.title : '';
                        })
                        .filter(Boolean)
                        .join(' \u00b7 ');

                    if (titles) {
                        body.appendChild(element('div', 'msg-sources', 'Based on: ' + titles));
                    }
                }

                wrap.appendChild(avatar);
                wrap.appendChild(body);
                messagesEl.appendChild(wrap);

                typeset(text);
                scrollToEnd();
            }

            function appendLoading() {
                const wrap = element('div', 'msg msg--tutor msg--loading');
                const avatar = element('div', 'msg-avatar', 'SA');
                const body = element('div', 'msg-body');
                const typing = element('div', 'typing');

                avatar.setAttribute('aria-hidden', 'true');
                typing.setAttribute('aria-label', 'Sir Akpa is typing');

                for (let index = 0; index < 3; index++) {
                    typing.appendChild(element('span'));
                }

                body.appendChild(element('div', 'msg-label', 'Sir Akpa'));
                body.appendChild(typing);
                wrap.appendChild(avatar);
                wrap.appendChild(body);
                messagesEl.appendChild(wrap);

                scrollToEnd();

                return wrap;
            }

            function appendError(message, retryText) {
                const wrap = element('div', 'msg msg--tutor msg--error');
                const avatar = element('div', 'msg-avatar', 'SA');
                const body = element('div', 'msg-body');

                avatar.setAttribute('aria-hidden', 'true');
                body.appendChild(element('div', 'msg-label', 'Sir Akpa'));
                body.appendChild(element('p', 'msg-text', message));

                if (retryText) {
                    const retry = element('button', 'retry-btn', 'Try again');

                    retry.type = 'button';
                    retry.addEventListener('click', function () {
                        wrap.remove();
                        send(retryText, false);
                    });

                    body.appendChild(retry);
                }

                wrap.appendChild(avatar);
                wrap.appendChild(body);
                messagesEl.appendChild(wrap);

                scrollToEnd();
            }

            function setBusy(value) {
                busy = value;

                sendButton.disabled = value;
                input.disabled = value;
                clearButton.disabled = value;
                attachBtn.disabled = value;
                micBtn.disabled = value || transcribing;
                removeImageButton.disabled = value;
                messagesEl.setAttribute('aria-busy', value ? 'true' : 'false');
                sendButton.textContent = value ? 'Sending...' : 'Send';
                note.textContent = value ? 'CalMathics AI is reading your question...' : '';
            }

            function clearSelectedImage() {
                selectedImage = null;

                if (selectedImageUrl) {
                    URL.revokeObjectURL(selectedImageUrl);
                    selectedImageUrl = null;
                }

                imageInput.value = '';
                imagePreview.classList.remove('is-visible');
                imagePreviewThumb.removeAttribute('src');
                attachBtn.setAttribute('data-has-image', 'false');
            }

            function showSelectedImage(file) {
                if (!file) {
                    clearSelectedImage();
                    return;
                }

                if (file.size > 8 * 1024 * 1024) {
                    clearSelectedImage();
                    note.textContent = 'That photo is too large. Please use one under 8 MB.';
                    return;
                }

                clearSelectedImage();

                selectedImage = file;
                selectedImageUrl = URL.createObjectURL(file);

                imagePreviewThumb.src = selectedImageUrl;
                imagePreviewName.textContent = file.name || 'Question photo ready to send';
                imagePreview.classList.add('is-visible');
                attachBtn.setAttribute('data-has-image', 'true');
                note.textContent = '';
            }

            function stopRecordingStream() {
                if (recordingStream) {
                    recordingStream.getTracks().forEach(function (track) {
                        track.stop();
                    });

                    recordingStream = null;
                }
            }

            function setTranscribing(value) {
                transcribing = value;
                micBtn.disabled = value || busy;
                sendButton.disabled = value || busy;
                input.disabled = value || busy;

                if (value) {
                    note.textContent = 'Turning your voice note into text...';
                }
            }

            async function startRecording() {
                if (busy || transcribing || recording) {
                    return;
                }

                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !window.MediaRecorder) {
                    note.textContent = 'Voice notes are not supported in this browser. Please type your question.';
                    return;
                }

                try {
                    recordingStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                } catch (error) {
                    note.textContent = 'Microphone access was blocked. Allow microphone access in your browser and try again.';
                    return;
                }

                recordedChunks = [];

                const preferredTypes = [
                    'audio/webm;codecs=opus',
                    'audio/webm',
                    'audio/mp4',
                    'audio/ogg'
                ];

                const mimeType = preferredTypes.find(function (type) {
                    return window.MediaRecorder.isTypeSupported(type);
                });

                try {
                    mediaRecorder = mimeType
                        ? new MediaRecorder(recordingStream, { mimeType: mimeType })
                        : new MediaRecorder(recordingStream);
                } catch (error) {
                    stopRecordingStream();
                    note.textContent = 'This browser could not start a voice recording. Please type your question.';
                    return;
                }

                const recorder = mediaRecorder;

                recorder.addEventListener('dataavailable', function (event) {
                    if (event.data && event.data.size > 0) {
                        recordedChunks.push(event.data);
                    }
                });

                recorder.addEventListener('stop', function () {
                    const type = recorder.mimeType || 'audio/webm';
                    const blob = new Blob(recordedChunks, { type: type });
                    recordedChunks = [];
                    stopRecordingStream();

                    if (blob.size < 1200) {
                        note.textContent = 'No sound was recorded. Tap the mic and try again.';
                        return;
                    }

                    transcribeVoiceNote(blob);
                });

                recorder.start();
                recording = true;
                micBtn.classList.add('is-recording');
                micBtn.setAttribute('aria-pressed', 'true');
                note.textContent = 'Recording... tap the mic again to stop.';
            }

            function stopRecording() {
                if (!recording || !mediaRecorder || mediaRecorder.state === 'inactive') {
                    return;
                }

                recording = false;
                micBtn.classList.remove('is-recording');
                micBtn.setAttribute('aria-pressed', 'false');
                note.textContent = 'Finishing your voice note...';
                mediaRecorder.stop();
            }

            async function transcribeVoiceNote(blob) {
                setTranscribing(true);

                try {
                    const formData = new FormData();
                    const extension = blob.type.indexOf('mp4') !== -1
                        ? 'm4a'
                        : (blob.type.indexOf('ogg') !== -1 ? 'ogg' : 'webm');

                    formData.append('audio', blob, 'voice-note.' + extension);

                    const response = await fetch(transcribeUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    });

                    const raw = await response.text();
                    let data = {};

                    try {
                        data = raw ? JSON.parse(raw) : {};
                    } catch (error) {
                        data = {};
                    }

                    if (!response.ok || !data.text) {
                        note.textContent = data.error || data.message || 'We could not read that voice note. Please try again or type your question.';
                        return;
                    }

                    input.value = data.text;
                    note.textContent = 'Voice note converted. Check the text, then tap Send.';
                    input.focus();
                } catch (error) {
                    note.textContent = 'Connection problem while reading your voice note. Check your internet and try again.';
                } finally {
                    setTranscribing(false);
                }
            }

            function toggleRecording() {
                if (recording) {
                    stopRecording();
                } else {
                    startRecording();
                }
            }

            async function send(text, echo) {
                if (recording) {
                    note.textContent = 'Tap the mic to stop recording before sending.';
                    return;
                }

                const message = String(text || '').trim();
                const photo = selectedImage;

                if ((!message && !photo) || busy) {
                    if (!busy) {
                        note.textContent = 'Type a question or attach a photo of it first.';
                        input.focus();
                    }

                    return;
                }

                if (echo !== false) {
                    appendStudentMessage(message, photo ? URL.createObjectURL(photo) : null);
                }

                input.value = '';
                setBusy(true);

                const loading = appendLoading();

                try {
                    const formData = new FormData();

                    formData.append('message', message);

                    if (photo) {
                        formData.append('image', photo, photo.name || 'question.jpg');
                    }

                    const response = await fetch(askUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    });

                    const raw = await response.text();
                    let data = {};

                    try {
                        data = raw ? JSON.parse(raw) : {};
                    } catch (error) {
                        data = {};
                    }

                    loading.remove();

                    if (!response.ok) {
                        let fallback = 'CalMathics AI could not answer that just now. Please try again.';

                        if (response.status === 429) {
                            fallback = 'CalMathics AI is receiving too many questions right now. Please wait a moment and try again.';
                        }

                        if (response.status === 422) {
                            fallback = 'Please check the photo or question and try again.';
                        }

                        appendError(data.error || data.message || fallback, message || null);
                        return;
                    }

                    clearSelectedImage();
                    appendTutorMessage(data);
                } catch (error) {
                    loading.remove();
                    appendError('Connection problem. Check your internet connection and try again.', message || null);
                } finally {
                    setBusy(false);
                    input.focus();
                }
            }

            function renderWelcome() {
                const template = document.getElementById('welcomeTemplate');

                if (template) {
                    messagesEl.appendChild(template.content.cloneNode(true));
                }
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                send(input.value, true);
            });

            attachBtn.addEventListener('click', function () {
                if (!busy) {
                    imageInput.click();
                }
            });

            micBtn.addEventListener('click', function () {
                if (!busy && !transcribing) {
                    toggleRecording();
                }
            });

            imageInput.addEventListener('change', function () {
                showSelectedImage(imageInput.files && imageInput.files[0]);
            });

            removeImageButton.addEventListener('click', function () {
                clearSelectedImage();
                input.focus();
            });

            clearButton.addEventListener('click', function () {
                if (busy) {
                    return;
                }

                if (recording) {
                    stopRecording();
                }

                messagesEl.replaceChildren();
                renderWelcome();
                input.value = '';
                note.textContent = '';
                clearSelectedImage();
                input.focus();
            });

            document.addEventListener('click', function (event) {
                const chip = event.target.closest('[data-prompt]');

                if (!chip || busy) {
                    return;
                }

                send(chip.getAttribute('data-prompt'), true);
            });

            const navToggle = document.getElementById('nav-toggle');
            const siteNav = document.getElementById('site-nav');

            if (navToggle && siteNav) {
                navToggle.addEventListener('click', function () {
                    const open = siteNav.classList.toggle('nav-open');

                    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }

            renderWelcome();
        })();
    </script>
    @include('components.cookie-consent')
</body>
</html>
