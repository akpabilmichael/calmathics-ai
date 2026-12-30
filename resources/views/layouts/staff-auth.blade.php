<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>Staff Login | CalMathics</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|sora:500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
            --danger: #8A2C1D;
            --success: #14624A;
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

        h1, h2, h3 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.03em; }
        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        .staff-auth {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.04fr) minmax(0, 0.96fr);
            background: var(--surface);
        }

        /* BRAND PANEL */
        .staff-brand-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 40px;
            padding: 44px 52px;
            color: #fff;
            background:
                radial-gradient(720px 420px at 88% 2%, rgba(69, 103, 183, 0.52), transparent 62%),
                radial-gradient(520px 340px at 0% 100%, rgba(212, 167, 44, 0.16), transparent 62%),
                linear-gradient(160deg, #060D20 0%, #0A1530 52%, #12234A 100%);
        }
        .staff-brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 62px 62px;
            -webkit-mask-image: radial-gradient(ellipse at 55% 42%, #000 12%, transparent 72%);
            mask-image: radial-gradient(ellipse at 55% 42%, #000 12%, transparent 72%);
        }
        .staff-brand-panel::after {
            content: '';
            position: absolute;
            right: -150px;
            bottom: -170px;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            border: 1px solid rgba(242, 202, 98, 0.18);
            box-shadow: 0 0 0 60px rgba(242, 202, 98, 0.035), 0 0 0 120px rgba(242, 202, 98, 0.02);
            pointer-events: none;
        }
        .staff-brand,
        .staff-brand-copy,
        .staff-brand-foot { position: relative; z-index: 1; }

        .staff-brand { display: inline-flex; align-items: center; gap: 12px; align-self: flex-start; }
        .staff-brand-mark {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 14px 28px -14px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .staff-brand-name { font-family: 'Sora', sans-serif; font-size: 21px; font-weight: 700; letter-spacing: -0.02em; }
        .staff-brand-name .gold { color: var(--gold-bright); }
        .staff-tag {
            margin-left: 4px;
            padding: 5px 10px;
            border-radius: 999px;
            border: 1px solid rgba(242, 202, 98, 0.35);
            background: rgba(242, 202, 98, 0.12);
            color: var(--gold-bright);
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .staff-brand-copy { max-width: 560px; }
        .staff-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gold-bright);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
        .staff-eyebrow::before {
            content: '';
            width: 18px;
            height: 2px;
            border-radius: 2px;
            background: var(--gold-bright);
        }
        .staff-brand-copy h1 { margin-top: 16px; font-size: clamp(34px, 4vw, 50px); letter-spacing: -0.04em; }
        .staff-brand-copy h1 .grad {
            background: linear-gradient(100deg, #B8C9F4 0%, #FFFFFF 45%, #F2CA62 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .staff-brand-copy p { margin-top: 16px; max-width: 460px; color: #A9B6D2; font-size: 15px; line-height: 1.7; }

        .staff-points { display: grid; gap: 12px; margin: 28px 0 0; padding: 0; list-style: none; }
        .staff-points li { display: flex; align-items: flex-start; gap: 10px; color: #DCE5F7; font-size: 13.5px; }
        .staff-points svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; color: var(--gold-bright); }

        .staff-brand-foot { display: inline-flex; align-items: center; gap: 8px; color: #8FA0C2; font-size: 12px; }
        .staff-brand-foot .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--gold-bright); }

        /* FORM PANEL */
        .staff-form-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 44px 28px;
            background:
                radial-gradient(620px 420px at 100% 0%, rgba(109, 143, 232, 0.14), transparent 62%),
                var(--surface);
        }
        .staff-mobile-brand { display: none; align-items: center; gap: 10px; margin-bottom: 22px; }
        .staff-mobile-brand .staff-brand-name { color: var(--ink); }
        .staff-mobile-brand .staff-brand-name .gold { color: var(--gold); }

        /* LOGIN CARD */
        .auth-card {
            width: 100%;
            max-width: 424px;
            padding: 34px;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 36px 72px -48px rgba(9, 20, 45, 0.55);
        }
        .auth-kicker {
            display: inline-block;
            color: var(--blue-600);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }
        .auth-card h2 { margin-top: 9px; font-size: 28px; }
        .auth-sub { margin-top: 8px; color: var(--muted); font-size: 13.5px; line-height: 1.6; }

        .auth-alert {
            margin-top: 18px;
            padding: 11px 13px;
            border-radius: 10px;
            border: 1px solid #B9E4CF;
            background: #EAF8F1;
            color: var(--success);
            font-size: 12.5px;
            line-height: 1.55;
        }

        .auth-form { display: grid; gap: 16px; margin-top: 24px; }
        .auth-field { display: grid; gap: 6px; }
        .auth-field label { color: #33415C; font-size: 12.5px; font-weight: 700; }
        .auth-input-wrap { position: relative; }
        .auth-input {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #D8E0EE;
            border-radius: 11px;
            background: #F9FBFF;
            color: var(--ink);
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .auth-input::placeholder { color: #98A6C0; }
        .auth-input:focus {
            border-color: var(--blue-bright);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.14);
        }
        .auth-input.has-icon { padding-right: 48px; }
        .auth-toggle {
            position: absolute;
            top: 50%;
            right: 7px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
        }
        .auth-toggle:hover { background: var(--blue-soft); color: var(--blue-600); }
        .auth-toggle svg { width: 18px; height: 18px; }
        .auth-error { color: var(--danger); font-size: 12px; line-height: 1.5; }

        .auth-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .auth-check { display: inline-flex; align-items: center; gap: 8px; color: var(--muted); font-size: 12.5px; cursor: pointer; }
        .auth-check input { width: 15px; height: 15px; accent-color: var(--blue); }
        .auth-forgot { color: var(--blue-600); font-size: 12.5px; font-weight: 700; }
        .auth-forgot:hover { color: var(--blue); text-decoration: underline; }

        .auth-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 50px;
            margin-top: 2px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 18px 34px -18px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .auth-submit:hover { transform: translateY(-1px); box-shadow: 0 22px 38px -16px rgba(69, 103, 183, 1); }
        .auth-submit:disabled { cursor: wait; opacity: 0.75; transform: none; }
        .auth-submit svg { width: 17px; height: 17px; }

        .auth-alt {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 12.5px;
            text-align: center;
        }
        .auth-alt a { color: var(--blue-600); font-weight: 700; }
        .auth-alt a:hover { text-decoration: underline; }

        .staff-back { margin-top: 22px; color: var(--muted); font-size: 12px; }
        .staff-back a:hover { color: var(--blue-600); }

        @media (max-width: 980px) {
            .staff-auth { grid-template-columns: minmax(0, 1fr); }
            .staff-brand-panel { display: none; }
            .staff-form-panel { min-height: 100vh; padding: 32px 20px; }
            .staff-mobile-brand { display: inline-flex; }
        }
        @media (max-width: 480px) {
            .staff-form-panel { padding: 24px 16px; justify-content: flex-start; }
            .auth-card { padding: 26px 20px; border-radius: 16px; }
            .auth-card h2 { font-size: 25px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
    @include('components.mobile-styles')
</head>
<body>
    <div class="staff-auth">
        <aside class="staff-brand-panel" aria-label="CalMathics staff portal">
            <a href="/" class="staff-brand" aria-label="CalMathics home">
                <span class="staff-brand-mark" aria-hidden="true">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="staff-brand-name">Cal<span class="gold">Mathics</span></span>
                <span class="staff-tag">Staff</span>
            </a>

            <div class="staff-brand-copy">
                <span class="staff-eyebrow">Admin Portal</span>
                <h1>Manage CalMathics from <span class="grad">one clear place.</span></h1>
                <p>Orders, users, schools and toolkit access for the CalMathics team.</p>

                <ul class="staff-points">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                        Review orders, payments and delivery status.
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                        Manage users, schools and account access.
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                        Monitor curriculum and toolkit usage.
                    </li>
                </ul>
            </div>

            <span class="staff-brand-foot"><span class="dot"></span> Learn Smarter, Not Harder</span>
        </aside>

        <main class="staff-form-panel">
            <a href="/" class="staff-mobile-brand" aria-label="CalMathics home">
                <span class="staff-brand-mark" aria-hidden="true">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="staff-brand-name">Cal<span class="gold">Mathics</span></span>
            </a>

            {{ $slot }}

            <p class="staff-back"><a href="/">&larr; Back to CalMathics</a></p>
        </main>
    </div>

    @include('components.cookie-consent')
</body>
</html>
