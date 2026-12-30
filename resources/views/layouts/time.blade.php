<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TiME Assessment') | CalMathics</title>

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
            --shadow: 0 22px 50px -36px rgba(9, 20, 45, 0.45);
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
        fieldset { margin: 0; padding: 0; border: 0; }
        legend { padding: 0; }

        .t-topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(6, 13, 32, 0.97);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
        }
        .t-topbar-inner {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .t-brand { display: inline-flex; align-items: center; gap: 10px; }
        .t-brand-mark {
            width: 36px; height: 36px; border-radius: 10px;
            display: grid; place-items: center; color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 10px 22px -12px rgba(69, 103, 183, 0.95);
            flex-shrink: 0;
        }
        .t-brand-name { font-family: 'Sora', sans-serif; font-size: 18px; font-weight: 700; color: #fff; }
        .t-brand-name .gold { color: var(--gold-bright); }
        .t-tag {
            display: inline-flex; align-items: center; padding: 3px 8px; border-radius: 999px;
            border: 1px solid rgba(242, 202, 98, 0.35); background: rgba(242, 202, 98, 0.12);
            color: var(--gold-bright); font-size: 9.5px; font-weight: 800;
            letter-spacing: 0.12em; text-transform: uppercase;
        }
        .t-topbar-link { margin-left: auto; color: #C3CEE5; font-size: 12.5px; font-weight: 600; }
        .t-topbar-link:hover { color: #fff; }

        .t-shell { width: 100%; max-width: 1040px; margin: 0 auto; padding: 28px 20px 60px; }
        .t-shell--narrow { max-width: 820px; }

        .t-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 30px 28px;
            color: #fff;
            background:
                radial-gradient(circle at 92% 12%, rgba(242, 202, 98, 0.2), transparent 34%),
                linear-gradient(135deg, var(--navy-950), #12234B);
            box-shadow: var(--shadow);
            margin-bottom: 22px;
        }
        .t-hero h1 { font-size: clamp(26px, 4vw, 38px); font-weight: 700; }
        .t-hero p { margin-top: 10px; max-width: 650px; color: #C7D3EA; font-size: 14px; line-height: 1.7; }
        .t-hero .t-eyebrow { color: var(--gold-bright); }
        .t-eyebrow {
            display: inline-flex; align-items: center; gap: 7px; color: var(--blue-600);
            font-size: 10.5px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 9px;
        }
        .t-eyebrow::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }

        .t-card {
            background: #fff; border: 1px solid var(--line); border-radius: 18px;
            box-shadow: 0 16px 38px -34px rgba(9, 20, 45, 0.5); overflow: hidden;
        }
        .t-card + .t-card { margin-top: 18px; }
        .t-card-head { padding: 18px 20px; border-bottom: 1px solid var(--line); }
        .t-card-body { padding: 20px; }
        .t-card-title { font-size: 17px; font-weight: 700; }
        .t-card-note { margin-top: 4px; color: var(--muted); font-size: 12.5px; }

        .t-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .t-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }

        .t-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 46px; padding: 11px 18px; border-radius: 10px;
            border: 1px solid transparent; font-size: 13.5px; font-weight: 700;
            cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .t-btn:hover { transform: translateY(-1px); }
        .t-btn--primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 14px 28px -18px rgba(69, 103, 183, 0.95); }
        .t-btn--gold { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; box-shadow: 0 14px 28px -18px rgba(212, 167, 44, 0.9); }
        .t-btn--outline { background: #fff; border-color: #C9D3E6; color: var(--blue-600); }
        .t-btn--outline:hover { background: var(--blue-soft); }
        .t-btn--small { min-height: 36px; padding: 7px 12px; font-size: 12px; border-radius: 8px; }
        .t-btn--block { width: 100%; }

        .t-section-head { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 8px; margin-bottom: 14px; }
        .t-section-head h2 { font-size: 18px; font-weight: 700; }
        .t-section-head span { color: var(--muted); font-size: 12px; }

        .t-field { margin-bottom: 18px; }
        .t-field > label, .t-label { display: block; margin-bottom: 7px; color: var(--ink); font-size: 13.5px; font-weight: 650; }
        .t-help { margin-top: 5px; color: var(--muted); font-size: 12px; }
        .t-field input[type="text"],
        .t-field input[type="email"],
        .t-field input[type="date"],
        .t-field input[type="number"],
        .t-field input[type="password"],
        .t-field select,
        .t-field textarea {
            width: 100%; min-height: 46px; padding: 10px 12px;
            border: 1px solid #CFD8E8; border-radius: 9px; background: #FBFCFE;
            color: var(--ink); font-size: 14px; outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .t-field textarea { min-height: 100px; resize: vertical; }
        .t-field input:focus, .t-field select:focus, .t-field textarea:focus {
            border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13);
        }

        .t-options { display: grid; gap: 8px; }
        .t-options--2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .t-options--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .t-options--5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        .t-option {
            display: flex; align-items: flex-start; gap: 9px;
            padding: 11px 12px; border: 1px solid #DCE3EF; border-radius: 9px;
            background: #FBFCFE; cursor: pointer; font-size: 13px; line-height: 1.5;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .t-option:hover { border-color: #B9C8EA; background: var(--blue-soft); }
        .t-option input { margin-top: 3px; accent-color: var(--blue); flex-shrink: 0; }
        .t-option span { min-width: 0; }

        .t-question { padding: 16px 0; border-bottom: 1px solid #EDF1F8; }
        .t-question:last-child { border-bottom: 0; padding-bottom: 0; }
        .t-question:first-child { padding-top: 0; }
        .t-question-title { display: flex; gap: 8px; margin-bottom: 10px; font-size: 13.5px; font-weight: 650; line-height: 1.55; }
        .t-question-number {
            flex-shrink: 0; display: inline-grid; place-items: center;
            width: 24px; height: 24px; border-radius: 7px;
            background: var(--blue-soft); color: var(--blue-600);
            font-family: 'Sora', sans-serif; font-size: 11px; font-weight: 700;
        }

        .t-likert { border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
        .t-likert-head, .t-likert-row {
            display: grid; grid-template-columns: minmax(0, 1fr) repeat(5, 42px);
            gap: 6px; align-items: center; padding: 9px 10px;
        }
        .t-likert-head { background: #F8FAFF; border-bottom: 1px solid var(--line); }
        .t-likert-head span { text-align: center; color: var(--muted); font-size: 9.5px; font-weight: 800; letter-spacing: 0.04em; }
        .t-likert-head span:first-child { text-align: left; }
        .t-likert-row { border-bottom: 1px solid #EDF1F8; }
        .t-likert-row:last-child { border-bottom: 0; }
        .t-likert-row:nth-child(odd) { background: #FCFDFF; }
        .t-likert-label { font-size: 12.5px; line-height: 1.5; }
        .t-likert-choice { display: grid; place-items: center; }
        .t-likert-choice input { width: 18px; height: 18px; accent-color: var(--blue); }

        .t-progress { height: 6px; background: #E9EEF7; border-radius: 999px; overflow: hidden; margin-top: 14px; }
        .t-progress span { display: block; height: 100%; width: 0; background: linear-gradient(90deg, var(--blue-bright), var(--gold)); transition: width 0.25s ease; }

        .t-alert { padding: 12px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; margin-bottom: 16px; }
        .t-alert--success { background: var(--success-bg); border: 1px solid var(--success-line); color: var(--success); }
        .t-alert--danger { background: var(--danger-bg); border: 1px solid var(--danger-line); color: var(--danger); }
        .t-alert--warning { background: var(--warning-bg); border: 1px solid var(--warning-line); color: var(--warning); }
        .t-alert--info { background: var(--blue-soft); border: 1px solid #DCE6FB; color: #2C4472; }

        .t-error { margin-top: 6px; color: var(--danger); font-size: 12px; font-weight: 600; }
        .t-invalid { border-color: var(--danger) !important; }

        .t-code {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 12px;
            padding: 22px; border-radius: 16px; border: 2px dashed #B9C8EA;
            background: var(--blue-soft); text-align: center;
        }
        .t-code strong {
            font-family: 'Sora', monospace; font-size: clamp(24px, 6vw, 38px);
            letter-spacing: 0.06em; color: var(--blue-600); word-break: break-all;
        }
        .t-code-note { width: 100%; color: var(--muted); font-size: 12.5px; }

        .t-meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 18px; }
        .t-meta div { padding-bottom: 9px; border-bottom: 1px solid #EDF1F8; }
        .t-meta small { display: block; color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; }
        .t-meta span { font-size: 13.5px; font-weight: 600; }

        .t-table { width: 100%; border-collapse: collapse; }
        .t-table th, .t-table td { padding: 9px 10px; border-bottom: 1px solid #EDF1F8; text-align: left; font-size: 12.5px; }
        .t-table th { background: #F8FAFF; color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase; }

        .t-slip {
            max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid var(--line);
            border-radius: 16px; padding: 24px; box-shadow: var(--shadow);
        }
        .t-slip-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 12px; border-bottom: 2px solid var(--gold); margin-bottom: 16px; }
        .t-slip-title { font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; }
        .t-slip-title small { display: block; color: var(--muted); font-size: 9.5px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; }
        .t-slip-code { margin: 16px 0; padding: 14px; border-radius: 10px; background: var(--blue-soft); text-align: center; }
        .t-slip-code strong { font-family: 'Sora', monospace; font-size: 25px; letter-spacing: 0.05em; color: var(--blue-600); }
        .t-slip-foot { margin-top: 16px; padding-top: 12px; border-top: 1px solid var(--line); color: var(--muted); font-size: 10.5px; line-height: 1.6; }

        .t-print-actions { display: flex; flex-wrap: wrap; gap: 9px; justify-content: center; margin-bottom: 18px; }

        .t-footer { padding: 26px 20px 40px; text-align: center; color: var(--muted); font-size: 11.5px; }
        .t-footer a { color: var(--blue-600); font-weight: 700; }

        .t-list { margin: 8px 0 0; padding-left: 20px; color: var(--muted); font-size: 13px; line-height: 1.7; }
        .t-list li + li { margin-top: 4px; }

        @media (max-width: 760px) {
            .t-shell { padding: 20px 14px 48px; }
            .t-hero { padding: 24px 20px; border-radius: 18px; }
            .t-grid-2, .t-grid-3 { grid-template-columns: 1fr; }
            .t-options--2, .t-options--3, .t-options--5 { grid-template-columns: 1fr; }
            .t-meta { grid-template-columns: 1fr; }
            .t-likert-head, .t-likert-row { grid-template-columns: minmax(0, 1fr) repeat(5, 32px); gap: 3px; padding: 8px 7px; }
            .t-likert-head span { font-size: 8.5px; }
            .t-likert-choice input { width: 20px; height: 20px; }
            .t-card-body { padding: 16px; }
            .t-card-head { padding: 15px 16px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <header class="t-topbar">
        <div class="t-topbar-inner">
            <a href="{{ route('time.landing') }}" class="t-brand" aria-label="CalMathics TiME assessment portal">
                <span class="t-brand-mark" aria-hidden="true">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="t-brand-name">Cal<span class="gold">Mathics</span></span>
                <span class="t-tag">TiME</span>
            </a>
            <a href="{{ route('time.landing') }}" class="t-topbar-link">Assessment home</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="t-footer">
        CalMathics TiME · Technology-Integrated Mathematics Education ·
        <a href="{{ route('programs') }}">About the programme</a>
    </footer>

    <script src="{{ asset('js/time-validation.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
