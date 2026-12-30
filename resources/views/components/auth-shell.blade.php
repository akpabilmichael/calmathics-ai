@props(['title' => 'Welcome', 'subtitle' => '', 'eyebrow' => 'CalMathics account', 'showCookies' => false])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="description" content="{{ $title }} — CalMathics, the WASSCE scientific calculator platform.">
    <title>{{ $title }} | CalMathics</title>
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
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ink);
            background: #F4F6FB;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.03em; }
        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }

        .auth-shell { min-height: 100vh; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }

        /* BRAND PANEL */
        .auth-brand {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 40px;
            padding: 46px 52px;
            color: #fff;
            background:
                radial-gradient(720px 420px at 85% 5%, rgba(69, 103, 183, 0.5), transparent 62%),
                radial-gradient(520px 360px at 0% 100%, rgba(212, 167, 44, 0.2), transparent 60%),
                linear-gradient(165deg, #060D20 0%, #0A1530 58%, #0B1735 100%);
        }
        .auth-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 62px 62px;
            -webkit-mask-image: radial-gradient(ellipse at 45% 40%, #000 10%, transparent 76%);
            mask-image: radial-gradient(ellipse at 45% 40%, #000 10%, transparent 76%);
        }
        .brand-row { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 12px; }
        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 14px 28px -12px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
            color: #fff;
            flex-shrink: 0;
        }
        .brand-name { font-family: 'Sora', sans-serif; font-size: 22px; font-weight: 700; letter-spacing: -0.02em; }
        .brand-name .gold { color: var(--gold-bright); }

        .brand-copy { position: relative; z-index: 1; max-width: 430px; }
        .brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            color: #C9D6F0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .brand-eyebrow .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--gold-bright); }
        .brand-copy h2 { margin-top: 18px; font-size: clamp(28px, 3vw, 40px); font-weight: 700; letter-spacing: -0.035em; }
        .brand-copy h2 .grad {
            background: linear-gradient(120deg, #F2CA62, #D4A72C);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .brand-copy p { margin-top: 14px; color: #A9B6D2; font-size: 14.5px; line-height: 1.7; }

        .brand-points { position: relative; z-index: 1; display: grid; gap: 12px; }
        .brand-point { display: flex; align-items: flex-start; gap: 11px; color: #C4D0E8; font-size: 13px; }
        .brand-point .tick {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(212, 167, 44, 0.18);
            color: var(--gold-bright);
            font-size: 11px;
            font-weight: 800;
        }

        /* FORM PANEL */
        .auth-main { display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-card { width: 100%; max-width: 470px; }
        .auth-mobile-brand { display: none; }

        .auth-head { margin-bottom: 24px; }
        .auth-eyebrow {
            display: inline-block;
            color: var(--blue-600);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.13em;
            text-transform: uppercase;
        }
        .auth-head h1 { margin-top: 8px; font-size: clamp(26px, 3vw, 32px); font-weight: 700; }
        .auth-head p { margin-top: 8px; color: var(--muted); font-size: 14px; line-height: 1.65; }

        .auth-panel {
            padding: 26px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 30px 60px -42px rgba(9, 20, 45, 0.55);
        }

        .form-group { margin-bottom: 16px; }
        .form-group > label,
        .field-label {
            display: block;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .field {
            width: 100%;
            min-height: 48px;
            padding: 0 14px;
            border: 1px solid #CFD8E8;
            border-radius: 11px;
            background: #FBFCFE;
            color: var(--ink);
            font-size: 14.5px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .field::placeholder { color: #93A0B8; }
        .field:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }
        select.field { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235D6B8A' stroke-width='1.7' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 16px center; padding-right: 40px; }

        .phone-row { display: grid; grid-template-columns: 96px minmax(0, 1fr); gap: 10px; }
        .phone-row .field { min-width: 0; }

        .error-text { margin-top: 6px; color: #B42318; font-size: 12.5px; font-weight: 500; }

        .submit-btn {
            width: 100%;
            min-height: 50px;
            margin-top: 6px;
            border: 0;
            border-radius: 11px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 18px 34px -18px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }
        .submit-btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 22px 40px -18px rgba(69, 103, 183, 0.95); }
        .submit-btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .submit-btn--gold {
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05;
            box-shadow: 0 18px 34px -18px rgba(212, 167, 44, 0.9);
        }

        .alert { margin-bottom: 16px; padding: 12px 14px; border-radius: 10px; font-size: 13px; line-height: 1.6; }
        .alert-error { background: #FFF4F1; border: 1px solid #F3C9C2; color: #8A2C1D; }
        .alert-success { background: #EAF8F1; border: 1px solid #B9E4CF; color: #14624A; }
        .alert-note { background: #FFF9E8; border: 1px solid #F3E3B4; color: #7A5A05; }

        .form-foot { margin-top: 18px; color: var(--muted); font-size: 13px; text-align: center; }
        .form-foot a { color: var(--blue-600); font-weight: 700; }
        .form-foot a:hover { text-decoration: underline; }

        .check-row { display: flex; align-items: flex-start; gap: 10px; margin: 18px 0 6px; font-size: 12.5px; color: #33415C; line-height: 1.6; }
        .check-row input { margin-top: 3px; width: 16px; height: 16px; accent-color: var(--blue); flex-shrink: 0; }
        .check-row a { color: var(--blue-600); font-weight: 700; text-decoration: underline; }

        .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; color: #93A0B8; font-size: 11.5px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--line); }

        .otp-input {
            width: 100%;
            min-height: 58px;
            padding: 0 18px;
            border: 1px solid #CFD8E8;
            border-radius: 11px;
            background: #FBFCFE;
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 12px;
            text-align: center;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .otp-input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }

        .phone-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--blue-soft);
            border: 1px solid #DCE5F8;
            color: var(--blue-600);
            font-size: 13px;
            font-weight: 700;
        }

        .link-quiet { color: var(--blue-600); font-weight: 600; }
        .link-quiet:hover { text-decoration: underline; }

        .auth-legal {
            margin-top: 22px;
            text-align: center;
            color: var(--muted);
            font-size: 11.5px;
            line-height: 1.7;
        }
        .auth-legal a,
        .auth-legal button {
            background: none;
            border: 0;
            padding: 0;
            color: var(--blue-600);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .auth-shell { grid-template-columns: minmax(0, 1fr); }
            .auth-brand { display: none; }
            .auth-main { padding: 30px 18px 48px; align-items: flex-start; }
            .auth-card { max-width: 520px; margin: 0 auto; }
            .auth-mobile-brand {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 26px;
                color: var(--ink);
                font-family: 'Sora', sans-serif;
                font-weight: 700;
                font-size: 19px;
            }
            .auth-mobile-brand .brand-mark {
                width: 36px; height: 36px; border-radius: 10px;
                background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
                color: #fff; display: grid; place-items: center;
            }
            .auth-mobile-brand .gold { color: var(--gold); }
        }
        @media (max-width: 480px) {
            .auth-panel { padding: 20px; border-radius: 16px; }
            .otp-input { font-size: 24px; letter-spacing: 8px; }
            .phone-row { grid-template-columns: 88px minmax(0, 1fr); }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>
    @include('components.mobile-styles')
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-brand">
            <a href="/" class="brand-row" aria-label="CalMathics home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="brand-name">Cal<span class="gold">Mathics</span></span>
            </a>

            <div class="brand-copy">
                <span class="brand-eyebrow"><span class="dot"></span> WASSCE · 991ES Plus · AI</span>
                <h2>One number.<br>Your whole <span class="grad">CalMathics</span> account.</h2>
                <p>Register once with your phone number. After that you simply sign in with the same number — no email, no password, no OTP every time.</p>
                <div class="brand-points" style="margin-top:26px;">
                    <div class="brand-point"><span class="tick">✓</span><span>CalMathics AI solves questions from text or a photo.</span></div>
                    <div class="brand-point"><span class="tick">✓</span><span>WASSCE quiz games with real calculator keys.</span></div>
                    <div class="brand-point"><span class="tick">✓</span><span>Works on any phone, tablet or computer.</span></div>
                    <div class="brand-point"><span class="tick">✓</span><span>Peer Learning connects students with mentors and public academic discussions.</span></div>
                </div>
            </div>

            <span style="position:relative;z-index:1;color:#7385A8;font-size:12px;">&copy; {{ date('Y') }} CalMathics. Learn Smarter, Not Harder.</span>
        </aside>

        <main class="auth-main">
            <div class="auth-card">
                <a href="/" class="auth-mobile-brand" aria-label="CalMathics home">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                            <path d="M8 6.5h8"></path>
                            <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                        </svg>
                    </span>
                    <span>Cal<span class="gold">Mathics</span></span>
                </a>

                <div class="auth-head">
                    <span class="auth-eyebrow">{{ $eyebrow }}</span>
                    <h1>{{ $title }}</h1>
                    @if ($subtitle !== '')
                        <p>{{ $subtitle }}</p>
                    @endif
                </div>

                <div class="auth-panel">
                    {{ $slot }}
                </div>

                <p class="auth-legal">
                    <a href="{{ route('legal.cookies') }}">Cookie policy</a>
                    &middot;
                    <button type="button" data-cookie-settings>Cookie settings</button>
                </p>
            </div>
        </main>
    </div>
    @include('components.cookie-consent', ['autoShow' => $showCookies])
</body>
</html>
