<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CalMathics blends an AI maths tutor, interactive exam games and the complete WASSCE scientific calculator toolkit — so every student masters the 991ES Plus with confidence.">
    <meta name="theme-color" content="#060D20">

    <title>CalMathics — Master the Scientific Calculator for WASSCE</title>

    <x-seo
        title="CalMathics — Master the Scientific Calculator for WASSCE"
        description="CalMathics blends an AI maths tutor, interactive WASSCE games and the complete scientific calculator toolkit — so every Ghanaian SHS student masters the Casio 991ES Plus with confidence."
        :keywords="['CalMathics home', 'learn 991ES Plus online', 'WASSCE calculator practice']"
        schema-type="WebPage"
    />

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|sora:500,600,700,800&display=swap" rel="stylesheet">

    <script>document.documentElement.classList.add('js');</script>

    <style>
        /* ============================================================
           TOKENS + BASE
        ============================================================ */
        :root {
            --navy-950: #060D20;
            --navy-900: #0A1530;
            --navy-800: #101F42;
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
            --white: #ffffff;
            --shadow: 0 30px 60px -30px rgba(9, 20, 45, 0.3);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ink);
            background: var(--white);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        p { margin: 0; }
        h1, h2, h3, h4 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.025em; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        .shell {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 28px;
        }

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
           BUTTONS
        ============================================================ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 14px 22px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 600;
            letter-spacing: 0.01em;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
        }
        .btn svg { width: 18px; height: 18px; flex-shrink: 0; }
        .btn-primary {
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            box-shadow: 0 16px 34px -14px rgba(69, 103, 183, 0.9);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 22px 42px -14px rgba(69, 103, 183, 1); }
        .btn-gold {
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05;
            box-shadow: 0 16px 34px -16px rgba(212, 167, 44, 0.85);
        }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 22px 40px -16px rgba(212, 167, 44, 0.95); }
        .btn-ghost {
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }
        .btn-ghost:hover { background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.32); transform: translateY(-2px); }
        .btn-whatsapp {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 14px 20px;
            border-radius: 11px;
            border: 1px solid rgba(37, 211, 102, 0.55);
            background: rgba(37, 211, 102, 0.14);
            color: #C9FFDD;
            font-weight: 700;
            font-size: 14.5px;
            transition: background 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
        }
        .btn-whatsapp svg { width: 18px; height: 18px; color: #37E07A; }
        .btn-whatsapp:hover { background: rgba(37, 211, 102, 0.24); border-color: rgba(37, 211, 102, 0.85); transform: translateY(-2px); }
        .btn-outline { border-color: var(--line); background: #fff; color: var(--ink); }
        .btn-outline:hover { border-color: #C9D3E6; box-shadow: 0 12px 26px -16px rgba(9, 20, 45, 0.35); transform: translateY(-2px); }

        /* ============================================================
           NAVIGATION
        ============================================================ */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(6, 13, 32, 0.9);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nav-inner { display: flex; align-items: center; height: 74px; gap: 28px; }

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
        .brand-name {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #fff;
        }
        .brand-name .gold { color: var(--gold-bright); }

        .nav-menu { display: flex; align-items: center; gap: 24px; margin-left: auto; }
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
        .nav-links a.is-active { color: #fff; background: rgba(255, 255, 255, 0.09); }
        .nav-dropdown { position: relative; }
        .nav-dropdown summary {
            list-style: none; display: inline-flex; align-items: center; gap: 5px;
            padding: 8px 9px; border-radius: 8px; color: #C6D1E7;
            font-size: 13px; font-weight: 500; cursor: pointer;
        }
        .nav-dropdown summary::-webkit-details-marker { display: none; }
        .nav-dropdown summary::after { content: '▾'; font-size: 10px; color: #8FA6C8; }
        .nav-dropdown summary:hover, .nav-dropdown[open] summary { background: rgba(255, 255, 255, 0.07); color: #fff; }
        .nav-dropdown-menu {
            position: absolute; top: calc(100% + 8px); left: 0; min-width: 196px; z-index: 130;
            padding: 6px; border-radius: 12px; display: grid; gap: 2px;
            background: #0B1735; border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 24px 50px -24px rgba(0, 0, 0, 0.8);
        }
        .nav-dropdown-menu a { padding: 9px 11px; border-radius: 8px; }
        .nav-dropdown-menu a:hover { background: rgba(255, 255, 255, 0.08); }
        .nav-dropdown:not([open]) .nav-dropdown-menu { display: none; }

        .nav-actions { display: flex; align-items: center; gap: 9px; }
        .nav-login {
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            color: #DCE5F7;
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .nav-login:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.3); }
        .nav-cta {
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 700;
            color: #231A05;
            background: linear-gradient(135deg, #F5D274, var(--gold));
            box-shadow: 0 10px 22px -12px rgba(212, 167, 44, 0.9);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .nav-cta:hover { transform: translateY(-1px); box-shadow: 0 14px 26px -12px rgba(212, 167, 44, 1); }

        .user-chip { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #DCE5F7; }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 11px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
        }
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

        /* ============================================================
           HERO
        ============================================================ */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 76px 0 104px;
            color: #fff;
            background:
                radial-gradient(900px 520px at 78% 8%, rgba(69, 103, 183, 0.38), transparent 62%),
                radial-gradient(680px 420px at 8% 92%, rgba(212, 167, 44, 0.14), transparent 62%),
                linear-gradient(180deg, #060D20 0%, #0A1530 62%, #0B1735 100%);
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse at 50% 42%, #000 18%, transparent 76%);
            mask-image: radial-gradient(ellipse at 50% 42%, #000 18%, transparent 76%);
        }
        .hero::after {
            content: '';
            position: absolute;
            top: -170px;
            right: -130px;
            width: 540px;
            height: 540px;
            border-radius: 50%;
            pointer-events: none;
            background: radial-gradient(circle, rgba(242, 202, 98, 0.17), transparent 65%);
        }
        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.02fr 0.98fr;
            align-items: center;
            gap: 54px;
        }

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
        .eyebrow .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold-bright);
            box-shadow: 0 0 0 4px rgba(242, 202, 98, 0.16);
            animation: pulse 2.4s ease-in-out infinite;
        }

        .hero h1 {
            margin: 22px 0 18px;
            font-size: clamp(38px, 4.4vw, 58px);
            font-weight: 700;
            line-height: 1.04;
            letter-spacing: -0.035em;
        }
        .hero h1 .grad {
            background: linear-gradient(100deg, #8FA6E8 0%, #C7D6FF 44%, #F2CA62 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero-copy { max-width: 540px; color: #A9B6D2; font-size: 16.5px; line-height: 1.7; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
        .hero-meta { display: flex; flex-wrap: wrap; gap: 18px; margin-top: 26px; color: #8FA0C2; font-size: 13px; font-weight: 500; }
        .hero-meta span { display: inline-flex; align-items: center; gap: 7px; }
        .hero-meta svg { width: 15px; height: 15px; color: var(--gold-bright); flex-shrink: 0; }

        /* ============================================================
           HERO CALCULATOR
        ============================================================ */
        .calc-wrap { position: relative; width: 100%; max-width: 380px; margin: 0 8px 0 auto; align-self: start; }
        .calc-glow {
            position: absolute;
            inset: -40px;
            z-index: 0;
            border-radius: 50%;
            background: radial-gradient(circle at 50% 45%, rgba(109, 143, 232, 0.42), transparent 68%);
            filter: blur(24px);
            pointer-events: none;
        }
        .product-shot {
            position: relative;
            z-index: 1;
            padding: 16px 16px 14px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 24px;
            background: linear-gradient(160deg, rgba(24, 42, 82, 0.92), rgba(8, 17, 38, 0.96));
            box-shadow: 0 50px 90px -44px rgba(0, 0, 0, 0.9), inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }
        .product-shot img {
            display: block;
            width: 100%;
            height: 340px;
            object-fit: contain;
            border-radius: 16px;
            background: #fff;
            padding: 10px;
        }
        .product-shot-buy {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.01em;
            box-shadow: 0 14px 28px -16px rgba(212, 167, 44, 0.9);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .product-shot-buy:hover { transform: translateY(-1px); box-shadow: 0 18px 32px -16px rgba(212, 167, 44, 1); }
        .product-shot-buy svg { width: 15px; height: 15px; }
        .product-badge {
            position: absolute;
            top: -12px;
            left: 16px;
            z-index: 2;
            padding: 5px 11px;
            border-radius: 999px;
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            box-shadow: 0 10px 20px -12px rgba(212, 167, 44, 0.9);
        }
        .product-foot {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 12px 6px 2px;
        }
        .product-foot strong { color: #fff; font-family: 'Sora', sans-serif; font-size: 14px; letter-spacing: -0.01em; }
        .product-foot span { color: #8FA0C2; font-size: 11.5px; }

        .ai-keys {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
            margin: 8px 0 9px;
        }
        .ai-keys img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            padding: 2px;
            border-radius: 7px;
            background: #fff;
            border: 1px solid rgba(9, 20, 45, 0.12);
        }
        .ai-key-arrow { color: #8FA0C2; font-size: 12px; }

        .calc {
            position: relative;
            z-index: 1;
            padding: 18px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 26px;
            background: linear-gradient(155deg, #182A52 0%, #0C1834 45%, #081126 100%);
            box-shadow: 0 50px 90px -40px rgba(0, 0, 0, 0.9), inset 0 1px 0 rgba(255, 255, 255, 0.18);
            outline: none;
        }
        .calc:focus-visible { box-shadow: 0 0 0 3px rgba(242, 202, 98, 0.55), 0 50px 90px -40px rgba(0, 0, 0, 0.9); }

        .calc-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 2px 4px 12px; }
        .calc-brand { font-size: 11.5px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: #8FA6D4; }
        .calc-brand em { display: block; margin-top: 2px; font-style: normal; font-size: 9.5px; font-weight: 600; letter-spacing: 0.08em; color: #5F74A0; }
        .calc-mode {
            padding: 5px 9px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--gold-bright);
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .calc-mode:hover { background: rgba(255, 255, 255, 0.1); }

        .calc-screen {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 2px;
            min-height: 104px;
            padding: 12px 14px 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            background: linear-gradient(180deg, #071021, #0A1730);
            box-shadow: inset 0 2px 12px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }
        .calc-history {
            min-height: 15px;
            font-size: 10.5px;
            letter-spacing: 0.02em;
            color: #5E739B;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .calc-expression {
            font-family: 'Sora', sans-serif;
            font-size: clamp(20px, 2vw, 25px);
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: -0.01em;
            color: #EAF1FF;
            text-align: right;
            white-space: nowrap;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .calc-expression::-webkit-scrollbar { display: none; }
        .calc-expression.bump { animation: bump 0.25s ease; }
        .calc-preview {
            min-height: 16px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--gold-bright);
            text-align: right;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .calc-preview.is-error { color: #FF9E9E; }

        .calc-keys { display: grid; grid-template-columns: repeat(5, 1fr); gap: 7px; margin-top: 14px; }
        .key {
            display: grid;
            place-items: center;
            height: 42px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 9px;
            background: linear-gradient(180deg, #1C2C4F, #16233F);
            color: #E6EDFB;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            box-shadow: 0 2px 0 rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.07);
            transition: transform 0.12s ease, background 0.2s ease;
        }
        .key:hover { background: linear-gradient(180deg, #243761, #1A2A4C); }
        .key:active { transform: translateY(1px); box-shadow: 0 1px 0 rgba(0, 0, 0, 0.3); }
        .key-fn { font-size: 11.5px; color: #9FB4E8; background: linear-gradient(180deg, #162443, #111D37); }
        .key-fn:hover { background: linear-gradient(180deg, #1D2F54, #15223F); }
        .key-op { font-size: 16px; color: #CFE0FF; background: linear-gradient(180deg, #253C6C, #1C2E56); }
        .key-op:hover { background: linear-gradient(180deg, #2E487D, #213562); }
        .key-eq {
            color: #241B06;
            background: linear-gradient(180deg, #F5D274, #D4A72C);
            box-shadow: 0 2px 0 #9A7717, inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }
        .key-eq:hover { background: linear-gradient(180deg, #FFE08A, #E0B53A); }
        .key-clear { font-size: 11.5px; color: #FF9E9E; background: linear-gradient(180deg, #3A2030, #2A1725); }
        .key-clear:hover { background: linear-gradient(180deg, #4A283C, #331C2D); }
        .key-del { font-size: 11px; color: #FFD08A; background: linear-gradient(180deg, #3A2F1E, #2A2115); }
        .key-del:hover { background: linear-gradient(180deg, #4A3B26, #33281A); }

        .ai-float {
            position: absolute;
            left: -224px;
            bottom: 0;
            z-index: 2;
            width: 224px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 16px;
            background: #fff;
            color: var(--ink);
            box-shadow: 0 24px 50px -18px rgba(0, 0, 0, 0.55);
            animation: floatY 6s ease-in-out infinite;
        }
        .ai-head { display: flex; align-items: center; gap: 9px; margin-bottom: 9px; }
        .ai-avatar {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--blue), #1F3570);
        }
        .ai-name { display: block; font-size: 12px; font-weight: 700; line-height: 1.2; color: var(--ink); }
        .ai-role { display: block; font-size: 10px; font-weight: 500; color: var(--muted); }
        .ai-q { margin-bottom: 6px; padding: 7px 9px; border-radius: 9px; background: #F2F5FB; color: #41506E; font-size: 11px; }
        .ai-a { font-size: 11px; line-height: 1.5; color: #2C3A58; }
        .ai-a strong { color: var(--blue-600); }
        .ai-link { display: inline-flex; align-items: center; gap: 4px; margin-top: 8px; font-size: 10.5px; font-weight: 700; color: var(--blue); }
        .ai-link svg { width: 12px; height: 12px; }

        .score-float {
            position: absolute;
            top: 24px;
            right: -34px;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 18px 40px -18px rgba(0, 0, 0, 0.5);
            animation: floatY 7s ease-in-out infinite reverse;
        }
        .score-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: rgba(212, 167, 44, 0.16);
            color: #A57C15;
        }
        .score-icon svg { width: 15px; height: 15px; }
        .score-float strong { display: block; font-size: 11.5px; line-height: 1.2; color: var(--ink); }
        .score-float span { font-size: 9.5px; color: var(--muted); }
        .score-float .score-icon { font-size: 0; color: #A57C15; }

        /* ============================================================
           LEARNING PATHS
        ============================================================ */
        .paths { padding: 0; }
        .paths-head { max-width: 640px; margin: 0 auto 34px; text-align: center; }
        .paths-head h2 { font-size: clamp(26px, 3vw, 36px); }
        .paths-head p { margin-top: 12px; color: var(--muted); font-size: 14.5px; line-height: 1.7; }
        .path-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .path-card {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 28px;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 28px 56px -48px rgba(9, 20, 45, 0.55);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .path-card:hover { transform: translateY(-3px); border-color: #C9D6EE; box-shadow: 0 34px 60px -42px rgba(9, 20, 45, 0.55); }
        .path-card--ai { color: #fff; border-color: rgba(255, 255, 255, 0.1); background: radial-gradient(520px 220px at 88% 0%, rgba(212, 167, 44, 0.2), transparent 62%), linear-gradient(150deg, #0B1735, #12234A); }
        .path-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--blue-soft);
            border: 1px solid #DCE5F8;
            color: var(--blue-600);
        }
        .path-card--ai .path-icon { background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.16); color: var(--gold-bright); }
        .path-icon svg { width: 23px; height: 23px; }
        .path-tag { font-size: 10.5px; font-weight: 800; letter-spacing: 0.13em; text-transform: uppercase; color: var(--blue); }
        .path-card--ai .path-tag { color: var(--gold-bright); }
        .path-card h3 { font-size: 20px; }
        .path-card p { max-width: 430px; color: var(--muted); font-size: 13.5px; line-height: 1.7; }
        .path-card--ai p { color: #A9B6D2; }
        .path-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; color: var(--blue-600); font-size: 12.5px; font-weight: 700; }
        .path-card--ai .path-link { color: var(--gold-bright); }
        .path-link svg { width: 15px; height: 15px; transition: transform 0.2s ease; }
        .path-card:hover .path-link svg { transform: translateX(3px); }

        /* ============================================================
           SECTIONS
        ============================================================ */
        .section { padding: 92px 0; }
        .section-tight { padding: 72px 0; }
        .section-head { max-width: 660px; margin: 0 auto 46px; text-align: center; }
        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--blue);
        }
        .kicker::before {
            content: '';
            width: 18px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--blue), var(--gold));
        }
        .section-head h2 { font-size: clamp(28px, 3.2vw, 40px); font-weight: 700; }
        .section-head p { margin-top: 14px; font-size: 15.5px; line-height: 1.7; color: var(--muted); }

        /* ============================================================
           BENTO FEATURES
        ============================================================ */
        .bento { display: grid; grid-template-columns: repeat(12, 1fr); gap: 18px; }
        .bento-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 280px;
            padding: 26px;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .bento-card:hover { transform: translateY(-4px); border-color: #D6DEEB; box-shadow: 0 28px 50px -30px rgba(9, 20, 45, 0.35); }
        .span-7 { grid-column: span 7; }
        .span-5 { grid-column: span 5; }
        .bento-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
            border-radius: 12px;
            background: var(--blue-soft);
            color: var(--blue);
        }
        .bento-icon svg { width: 21px; height: 21px; }
        .bento-icon.gold { background: #FBF4E1; color: #A57C15; }
        .bento-card h3 { margin-bottom: 7px; font-size: 19px; font-weight: 700; }
        .bento-card p { max-width: 430px; font-size: 13.5px; line-height: 1.65; color: var(--muted); }
        .bento-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            padding-top: 18px;
            font-size: 13px;
            font-weight: 700;
            color: var(--blue-600);
        }
        .bento-link svg { width: 15px; height: 15px; transition: transform 0.2s ease; }
        .bento-card:hover .bento-link svg { transform: translateX(3px); }

        .bento-card.is-dark {
            border-color: rgba(255, 255, 255, 0.08);
            background: linear-gradient(150deg, #122550, #0A1735 65%);
            color: #fff;
        }
        .bento-card.is-dark p { color: #A9B8D6; }
        .bento-card.is-dark .bento-icon { background: rgba(109, 143, 232, 0.16); color: #B9CBFF; }
        .bento-card.is-dark .bento-link { color: var(--gold-bright); }

        .chat-mock { display: flex; flex-direction: column; gap: 7px; max-width: 400px; margin-top: 20px; }
        .chat-bubble {
            width: fit-content;
            max-width: 92%;
            padding: 8px 11px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.07);
            color: #DCE5F7;
            font-size: 11.5px;
            line-height: 1.5;
        }
        .chat-bubble b { color: var(--gold-bright); }
        .chat-bubble.me { margin-left: auto; border-color: rgba(109, 143, 232, 0.3); background: rgba(109, 143, 232, 0.2); }
        .chat-steps { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px; }
        .chat-steps span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #A9B8D6;
            font-size: 10px;
        }
        .chat-steps b { color: var(--gold-bright); }

        .mock-list { display: grid; gap: 6px; margin-top: auto; padding-top: 20px; }
        .mock-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 10px;
            border: 1px solid #EDF1F8;
            border-radius: 8px;
            background: #F7F9FD;
            font-size: 11px;
            color: #41506E;
        }
        .mock-row.bad { border-color: #FBE3E3; background: #FFF5F5; color: #9B3B3B; }
        .mock-row.good { border-color: #DCF2E2; background: #F3FBF5; color: #2C6B43; }
        .mock-row b { font-size: 11px; }
        .mock-note { margin-top: 8px; font-size: 10.5px; font-weight: 600; color: var(--muted); }

        .toolkit-mini {
            display: grid;
            place-items: center;
            margin-top: auto;
            padding: 16px;
            border: 1px solid #E6ECF7;
            border-radius: 14px;
            background: radial-gradient(circle at 50% 35%, #fff, #EDF2FB);
        }
        .toolkit-mini img { height: 112px; width: auto; object-fit: contain; filter: drop-shadow(0 14px 20px rgba(16, 35, 75, 0.22)); transition: transform 0.4s ease; }
        .bento-card:hover .toolkit-mini img { transform: translateY(-4px) scale(1.03); }

        .marks-mock { margin-top: auto; padding-top: 20px; }
        .marks-head {
            padding: 7px 10px;
            border-radius: 8px 8px 0 0;
            background: #0F1D3C;
            color: #C9D6F1;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .marks-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 10px;
            border: 1px solid #EDF1F8;
            border-top: 0;
            background: #fff;
            font-size: 11px;
            color: #41506E;
        }
        .marks-row:last-child { border-radius: 0 0 8px 8px; }
        .marks-row b { color: #2C6B43; }
        .marks-row.bad b { color: #B04A4A; }

        /* ============================================================
           PRODUCT / TOOLKIT
        ============================================================ */
        .product {
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, #F6F8FC 0%, #FFFFFF 100%);
        }
        .product-grid { display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 56px; }
        .product-visual {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 380px;
            padding: 38px;
            border: 1px solid #E0E8F5;
            border-radius: 24px;
            background: radial-gradient(circle at 50% 40%, #fff 0%, #E9EFFA 55%, #DCE6F7 100%);
            box-shadow: inset 0 1px 0 #fff;
        }
        .product-visual::before {
            content: '';
            position: absolute;
            inset: 22px;
            border: 1px dashed rgba(69, 103, 183, 0.22);
            border-radius: 50%;
            pointer-events: none;
        }
        .product-img {
            position: relative;
            width: auto;
            max-height: 340px;
            object-fit: contain;
            filter: drop-shadow(0 30px 40px rgba(16, 35, 75, 0.28));
            transition: transform 0.5s ease;
        }
        .product-visual:hover .product-img { transform: translateY(-6px) scale(1.02); }
        .price-badge {
            position: absolute;
            right: 22px;
            bottom: 22px;
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 18px 34px -18px rgba(9, 20, 45, 0.35);
        }
        .price-badge span { display: block; font-size: 10px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted); }
        .price-badge strong { font-family: 'Sora', sans-serif; font-size: 19px; color: var(--ink); }

        .product-copy h2 { margin-bottom: 14px; font-size: clamp(28px, 3vw, 38px); }
        .product-copy > p { max-width: 480px; font-size: 15px; line-height: 1.75; color: var(--muted); }
        .check-list { display: grid; gap: 11px; margin: 22px 0 26px; padding: 0; list-style: none; }
        .check-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 13.5px; color: #3A4866; line-height: 1.6; }
        .check-list li strong { display: block; color: var(--ink); font-size: 14px; }
        .check-list svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 3px; color: #2F8A5B; }
        .product-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .product-note { margin-top: 12px; font-size: 11.5px; color: var(--muted); }

        /* ============================================================
           PROGRAMMES
        ============================================================ */
        .programs-head { max-width: 660px; margin-bottom: 34px; }
        .programs-head h2 { font-size: clamp(26px, 3vw, 36px); }
        .programs-head p { margin-top: 12px; color: var(--muted); font-size: 14.5px; line-height: 1.7; }
        .programs-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .program-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 30px 60px -50px rgba(9, 20, 45, 0.55);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .program-card:hover { transform: translateY(-4px); border-color: #C9D6EE; box-shadow: 0 36px 66px -44px rgba(9, 20, 45, 0.55); }
        .program-media { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: #0B1735; }
        .program-media img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
        .program-card:hover .program-media img { transform: scale(1.03); }
        .program-body { display: flex; flex-direction: column; gap: 8px; padding: 24px; }
        .program-tag { align-self: flex-start; padding: 5px 11px; border-radius: 999px; background: var(--blue-soft); border: 1px solid #DCE5F8; color: var(--blue-600); font-size: 10px; font-weight: 800; letter-spacing: 0.11em; text-transform: uppercase; }
        .program-body h3 { font-size: 19.5px; }
        .program-body h3 span { display: block; margin-top: 3px; font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600; letter-spacing: 0; color: var(--muted); }
        .program-body p { color: #3A4866; font-size: 13.5px; line-height: 1.7; }
        .program-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; color: var(--blue-600); font-size: 12.5px; font-weight: 700; }
        .program-link svg { width: 15px; height: 15px; transition: transform 0.2s ease; }
        .program-card:hover .program-link svg { transform: translateX(3px); }

        /* ============================================================
           STEPS
        ============================================================ */
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .step { padding: 26px; border: 1px solid var(--line); border-radius: 18px; background: #fff; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .step:hover { transform: translateY(-3px); box-shadow: 0 24px 40px -30px rgba(9, 20, 45, 0.35); }
        .step-num {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--blue-soft), #DCE7FF);
            color: var(--blue-600);
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
        }
        .step h3 { margin-bottom: 7px; font-size: 16.5px; }
        .step p { font-size: 13px; line-height: 1.65; color: var(--muted); }

        /* ============================================================
           FINAL CTA
        ============================================================ */
        .cta-section { padding: 0 0 90px; }
        .cta-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 36px;
            padding: 54px;
            border-radius: 28px;
            background: linear-gradient(120deg, #122550 0%, #34549E 55%, #4567B7 100%);
            color: #fff;
            overflow: hidden;
            box-shadow: 0 40px 80px -40px rgba(18, 37, 80, 0.7);
        }
        .cta-panel::before {
            content: '';
            position: absolute;
            top: -160px;
            right: -90px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(242, 202, 98, 0.28), transparent 65%);
            pointer-events: none;
        }
        .cta-panel::after {
            content: 'π';
            position: absolute;
            right: 190px;
            bottom: -60px;
            font-family: 'Sora', sans-serif;
            font-size: 220px;
            font-weight: 700;
            line-height: 1;
            color: rgba(255, 255, 255, 0.05);
            pointer-events: none;
        }
        .cta-copy { position: relative; z-index: 1; }
        .cta-copy h2 { max-width: 560px; font-size: clamp(26px, 3vw, 36px); }
        .cta-copy p { max-width: 520px; margin-top: 12px; font-size: 14.5px; line-height: 1.7; color: #CFDAF0; }
        .cta-actions { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 10px; flex-shrink: 0; }

        /* ============================================================
           FOOTER
        ============================================================ */
        .site-footer { padding: 60px 0 0; border-top: 1px solid rgba(255, 255, 255, 0.07); background: var(--navy-950); color: #8C9AB8; }
        .footer-grid { display: grid; grid-template-columns: 1.6fr repeat(2, 1fr); gap: 36px; padding-bottom: 44px; }
        .footer-brand p { max-width: 300px; margin-top: 14px; font-size: 13px; line-height: 1.7; }
        .footer-col h4 { margin: 0 0 14px; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: #E8EEFB; }
        .footer-col a { display: block; padding: 5px 0; font-size: 13px; color: #8C9AB8; transition: color 0.2s ease; }
        .footer-col a:hover { color: #fff; }
        .footer-logout-form { margin: 0; }
        .footer-logout-button {
            display: block;
            width: 100%;
            padding: 5px 0;
            border: 0;
            background: none;
            color: #8C9AB8;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        .footer-logout-button:hover { color: #fff; }
        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 20px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            font-size: 12px;
        }
        .footer-bottom strong { color: #fff; }
        .footer-cookie {
            background: none; border: 0; padding: 0; color: inherit;
            font: inherit; cursor: pointer; text-decoration: underline;
        }
        .footer-cookie:hover { color: #fff; }
        .footer-badge { display: inline-flex; align-items: center; gap: 7px; font-size: 11.5px; color: #9AAACB; }
        .footer-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold-bright); }

        /* ============================================================
           MOTION
        ============================================================ */
        .js .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.7s cubic-bezier(0.2, 0.7, 0.2, 1), transform 0.7s cubic-bezier(0.2, 0.7, 0.2, 1);
        }
        .js .reveal.is-visible { opacity: 1; transform: none; }
        .reveal[data-delay="1"] { transition-delay: 0.08s; }
        .reveal[data-delay="2"] { transition-delay: 0.16s; }
        .reveal[data-delay="3"] { transition-delay: 0.24s; }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 4px rgba(242, 202, 98, 0.16); }
            50% { box-shadow: 0 0 0 7px rgba(242, 202, 98, 0.06); }
        }
        @keyframes floatY {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }
        @keyframes bump {
            0% { transform: scale(1); }
            50% { transform: scale(1.04); }
            100% { transform: scale(1); }
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 1100px) {
            .hero-grid { gap: 36px; }
            .calc-wrap { margin-right: 0; }
            .score-float { right: -16px; }
        }

        @media (max-width: 1199px) and (min-width: 901px) {
            .ai-float { display: none; }
        }

        @media (max-width: 980px) {
            .span-7, .span-5 { grid-column: span 6; }
            .bento-card { min-height: 260px; }
            .footer-grid { grid-template-columns: 1.3fr 1fr 1fr; }
            .footer-brand { grid-column: 1 / -1; }
        }

        @media (max-width: 1120px) {
            .nav-toggle { display: grid; }
            .nav-menu {
                position: absolute;
                top: calc(100% + 1px);
                left: 0;
                right: 0;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 16px;
                padding: 16px 24px 22px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                background: #08122A;
                box-shadow: 0 30px 40px -20px rgba(0, 0, 0, 0.6);
            }
            .site-nav.nav-open .nav-menu { display: flex; }
            .nav-links { flex-direction: column; align-items: stretch; gap: 2px; }
            .nav-links a { padding: 11px 12px; }
            .nav-dropdown summary { display: flex; width: 100%; padding: 11px 12px; }
            .nav-dropdown-menu { position: static; margin-top: 4px; box-shadow: none; background: rgba(255, 255, 255, 0.04); }
            .nav-actions { flex-direction: column; align-items: stretch; }
            .nav-actions .nav-login,
            .nav-actions .nav-cta,
            .nav-actions .nav-logout { width: 100%; text-align: center; }
            .user-chip { justify-content: center; padding: 4px 0; }
        }

        @media (max-width: 900px) {
            .nav-toggle { display: grid; }
            .nav-menu {
                position: absolute;
                top: calc(100% + 1px);
                left: 0;
                right: 0;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 16px;
                padding: 16px 24px 22px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                background: #08122A;
                box-shadow: 0 30px 40px -20px rgba(0, 0, 0, 0.6);
            }
            .site-nav.nav-open .nav-menu { display: flex; }
            .nav-links { flex-direction: column; align-items: stretch; gap: 2px; }
            .nav-links a { padding: 11px 12px; }
            .nav-dropdown summary { display: flex; width: 100%; padding: 11px 12px; }
            .nav-dropdown-menu { position: static; margin-top: 4px; box-shadow: none; background: rgba(255, 255, 255, 0.04); }
            .nav-actions { flex-direction: column; align-items: stretch; }
            .nav-actions .nav-login,
            .nav-actions .nav-cta,
            .nav-actions .nav-logout { width: 100%; text-align: center; }
            .user-chip { justify-content: center; padding: 4px 0; }

            .hero { padding: 54px 0 84px; }
            .hero-grid { grid-template-columns: 1fr; gap: 48px; }
            .hero-copy { max-width: 620px; }
            .calc-wrap { max-width: 360px; margin: 0 auto; }
            .ai-float {
                position: relative;
                left: auto;
                bottom: auto;
                width: 100%;
                max-width: 404px;
                margin: 16px auto 0;
                animation: none;
            }
            .score-float { display: none; }

            .path-grid { grid-template-columns: minmax(0, 1fr); }
            .programs-grid { grid-template-columns: minmax(0, 1fr); }

            .section { padding: 72px 0; }
            .section-tight { padding: 58px 0; }

            .product-grid { grid-template-columns: 1fr; gap: 36px; }
            .product-visual { min-height: 320px; }
            .product-img { max-height: 280px; }

            .steps { grid-template-columns: 1fr; }

            .cta-panel { flex-direction: column; align-items: flex-start; padding: 40px; }
            .cta-panel::after { right: -20px; }

            .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; }
        }

        @media (max-width: 720px) {
            .shell { padding: 0 20px; }
            .hero { padding: 44px 0 76px; }
            .hero h1 { font-size: clamp(34px, 8.6vw, 44px); }
            .hero-copy { font-size: 15.5px; }
            .hero-actions .btn { flex: 1 1 auto; }
            .hero-meta { gap: 12px; font-size: 12px; }

            .calc { padding: 15px; border-radius: 22px; }
            .calc-keys { gap: 6px; }
            .key { height: 40px; }
            .product-shot img { height: 270px; }

            .paths { padding: 0; }
            .path-card { padding: 22px; }

            .section { padding: 58px 0; }
            .section-head { margin-bottom: 34px; }
            .section-head p { font-size: 14.5px; }

            .bento-card { grid-column: span 12; min-height: 0; padding: 22px; }
            .bento-card.is-dark .chat-mock { max-width: none; }

            .product-visual { min-height: 280px; padding: 26px; }
            .product-img { max-height: 240px; }
            .price-badge { right: 14px; bottom: 14px; padding: 8px 12px; }

            .cta-section { padding-bottom: 64px; }
            .cta-panel { padding: 32px 26px; border-radius: 22px; }
            .cta-actions { width: 100%; }
            .cta-actions .btn { flex: 1 1 auto; }

            .footer-grid { grid-template-columns: 1fr; gap: 24px; padding-bottom: 32px; }
            .footer-brand { grid-column: auto; }
            .footer-bottom { justify-content: flex-start; }
        }

        @media (max-width: 430px) {
            .brand-name { font-size: 18px; }
            .nav-inner { height: 68px; }
            .program-body { padding: 20px; }
            .hero-actions .btn { width: 100%; }
            .score-float { display: none; }
            .key { height: 38px; font-size: 13px; }
            .key-fn { font-size: 10.5px; }
            .key-op { font-size: 15px; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js .reveal { opacity: 1; transform: none; }
        }
        /* ============================================================
           DIGITAL ACCESS + WHATSAPP
        ============================================================ */
        .btn-light {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 20px;
            border-radius: 11px;
            border: 1px solid #C9D6EE;
            background: #fff;
            color: var(--blue-600);
            font-weight: 700;
            font-size: 14.5px;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-light:hover { border-color: #A9BEE4; transform: translateY(-2px); box-shadow: 0 16px 30px -22px rgba(9, 20, 45, 0.6); }

        .qr-band {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
            align-items: center;
            gap: 40px;
            padding: 38px 40px;
            border: 1px solid #E1E7F3;
            border-radius: 24px;
            background: linear-gradient(135deg, #FFFFFF 0%, #F5F8FF 100%);
            box-shadow: 0 40px 80px -60px rgba(9, 20, 45, 0.6);
        }
        .qr-copy h2 { margin-top: 10px; font-size: clamp(23px, 2.6vw, 31px); letter-spacing: -0.035em; }
        .qr-copy > p { margin-top: 12px; color: var(--muted); font-size: 14.5px; line-height: 1.7; max-width: 560px; }
        .qr-steps { display: grid; gap: 10px; margin-top: 20px; }
        .qr-step { display: flex; align-items: flex-start; gap: 12px; }
        .qr-step > span {
            flex-shrink: 0;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--blue-soft);
            border: 1px solid #D5E0F7;
            color: var(--blue-600);
            font-size: 12px;
            font-weight: 800;
        }
        .qr-step strong { display: block; font-size: 13.5px; color: var(--ink); }
        .qr-step em { display: block; font-style: normal; font-size: 12.5px; color: var(--muted); margin-top: 1px; }
        .qr-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }

        .qr-visual { display: flex; flex-direction: column; align-items: center; gap: 12px; }
        .qr-frame {
            position: relative;
            width: 210px;
            height: 210px;
            padding: 16px;
            border-radius: 22px;
            background: #fff;
            border: 1px solid #DCE5F5;
            box-shadow: 0 30px 60px -40px rgba(9, 20, 45, 0.7);
            overflow: hidden;
        }
        .qr-frame svg { width: 100%; height: 100%; display: block; }
        .qr-scan-line {
            position: absolute;
            left: 12px;
            right: 12px;
            top: 18px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, transparent, #37E07A, transparent);
            box-shadow: 0 0 14px rgba(55, 224, 122, 0.75);
            animation: qrScan 2.6s ease-in-out infinite;
        }
        @keyframes qrScan {
            0%, 100% { top: 18px; opacity: 0.35; }
            50% { top: 178px; opacity: 1; }
        }
        .qr-caption { font-size: 12px; font-weight: 700; color: var(--muted); letter-spacing: 0.02em; }

        .wa-float {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 120;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 999px;
            background: #1FA855;
            color: #fff;
            font-size: 13.5px;
            font-weight: 700;
            box-shadow: 0 18px 40px -18px rgba(31, 168, 85, 0.9);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .wa-float:hover { transform: translateY(-2px); box-shadow: 0 24px 46px -18px rgba(31, 168, 85, 1); }
        .wa-float svg { width: 20px; height: 20px; }
        @media (max-width: 900px) {
            .qr-band { grid-template-columns: minmax(0, 1fr); padding: 28px 22px; gap: 28px; }
            .qr-visual { order: -1; }
            .qr-frame { width: 180px; height: 180px; }
            .qr-scan-line { animation: none; top: 50%; opacity: 0.5; }
        }
        @media (max-width: 560px) {
            .wa-float { padding: 12px; right: 14px; bottom: 14px; }
            .wa-float span { display: none; }
        }

    </style>
    @include('components.mobile-styles')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <!-- NAVIGATION -->
    <nav class="site-nav" id="site-nav">
        <div class="shell nav-inner">
            <a href="/" class="brand" aria-label="CalMathics home">
                <span class="brand-mark">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                    <a href="/" class="is-active">Home</a>
                    <a href="{{ route('toolkit') }}">Toolkit</a>
                    <a href="{{ route('learning-resources') }}">Learning Resources</a>
                    <a href="{{ route('programs') }}">Programs</a>
                    <a href="{{ url('/about') }}">About</a>
                    <a href="{{ route('team') }}">Our Team</a>
                </div>

                <div class="nav-actions">
                    @auth
                        <span class="user-chip">
                            @if(auth()->user()->avatarUrl())
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="user-avatar" style="object-fit:cover;">
                            @else
                                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                            {{ auth()->user()->name }}
                        </span>
                        <a href="{{ route('dashboard') }}" class="nav-login">Dashboard</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-login">Admin</a>
                        @endif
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

    <main id="main">
        <!-- HERO -->
        <section class="hero">
            <div class="shell hero-grid">
                <div class="hero-copy-wrap">
                    <span class="eyebrow reveal"><span class="dot"></span> EdTech &middot; AI &middot; Scientific calculators</span>

                    <h1 class="reveal" data-delay="1">
                        Master the <span class="grad">scientific calculator</span>. Own the exam.
                    </h1>

                    <p class="hero-copy reveal" data-delay="2">
                        CalMathics combines an AI maths tutor, interactive exam games and the complete
                        WASSCE toolkit &mdash; so every student learns the 991ES Plus with confidence, not guesswork.
                    </p>

                    <div class="hero-actions reveal" data-delay="2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                Go to dashboard
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('learning-resources') }}" class="btn btn-primary">
                                Start learning
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                            </a>
                        @endauth
                        <a href="{{ route('toolkit') }}" class="btn btn-ghost">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2.5" width="16" height="19" rx="3"></rect><path d="M8 6.5h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path></svg>
                            Explore the toolkit
                        </a>
                        <a href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20have%20a%20question%20about%20the%20toolkit." class="btn btn-whatsapp" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.6 2 2.2 6.4 2.2 11.84c0 1.74.46 3.44 1.32 4.94L2 22l5.36-1.4a9.86 9.86 0 0 0 4.68 1.19h.01c5.43 0 9.84-4.4 9.84-9.84C21.89 6.4 17.47 2 12.04 2zm5.76 14.02c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36.19 0 .39 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.09.19-.14.31-.28.48-.14.17-.29.38-.42.51-.14.14-.28.29-.12.57.16.29.71 1.17 1.53 1.9 1.05.93 1.94 1.22 2.22 1.36.28.14.44.12.61-.07.17-.19.7-.82.89-1.1.19-.29.38-.24.64-.14.26.09 1.66.78 1.94.92.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg>
                            WhatsApp us
                        </a>
                    </div>

                    <div class="hero-meta reveal" data-delay="3">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            WASSCE-aligned
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            991ES Plus workflows
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            AI help, 24/7
                        </span>
                    </div>
                </div>

                <div class="calc-wrap reveal" data-delay="2">
                    <div class="calc-glow" aria-hidden="true"></div>

                    <div class="score-float" aria-hidden="true">
                        <span class="score-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                        </span>
                        <div class="score-copy">
                            <strong>Exam-ready</strong>
                            <span>991ES Plus mode</span>
                        </div>
                    </div>

                    <div class="product-shot">
                        <span class="product-badge">This is what you receive</span>
                        <img src="{{ asset('calmathics-toolkit-exterior.png') }}" alt="CalMathics toolkit box with the 991ES Plus calculator and QR code pasted on the back">
                        <div class="product-foot">
                            <strong>CalMathics Toolkit</strong>
                            <span>991ES Plus calculator with QR code on the back</span>
                        </div>
                        <a href="{{ route('checkout') }}" class="product-shot-buy">
                            Buy Toolkit
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </div>

                    <div class="ai-float">
                        <div class="ai-head">
                            <span class="ai-avatar">AI</span>
                            <div>
                                <span class="ai-name">CalMathics AI</span>
                                <span class="ai-role">991ES Plus tutor</span>
                            </div>
                        </div>
                        <div class="ai-q">How do I find sin 35&deg;?</div>
                        <div class="ai-keys" aria-label="Calculator keys: sin, 3, 5, close bracket, equals">
                            <img src="{{ asset('calculator/buttons/sin.png') }}" alt="sin key">
                            <span class="ai-key-arrow">&rarr;</span>
                            <img src="{{ asset('calculator/buttons/3.png') }}" alt="3 key">
                            <span class="ai-key-arrow">&rarr;</span>
                            <img src="{{ asset('calculator/buttons/5.png') }}" alt="5 key">
                            <span class="ai-key-arrow">&rarr;</span>
                            <img src="{{ asset('calculator/buttons/closed_bracket.png') }}" alt="close bracket key">
                            <span class="ai-key-arrow">&rarr;</span>
                            <img src="{{ asset('calculator/buttons/equals.png') }}" alt="equals key">
                        </div>
                        <div class="ai-a">
                            Make sure the screen shows <strong>D</strong>, then read <strong>0.5736</strong>.
                        </div>
                        <a href="{{ url('/ai-tutor') }}" class="ai-link">
                            Try CalMathics AI
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- LEARNING PATHS -->
        <section class="paths" id="learning-paths">
            <div class="shell">
                <div class="paths-head reveal">
                    <span class="kicker">Learning Resources</span>
                    <h2>One account. Three ways to learn.</h2>
                    <p>Ask the AI tutor, play a game or learn with other students. Use the same CalMathics account for all three.</p>
                </div>

                <div class="path-grid">
                    <a href="{{ url('/ai-tutor') }}" class="path-card path-card--ai reveal">
                        <span class="path-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4L12 3z"></path><path d="M18.5 15.5l.9 2.1 2.1.9-2.1.9-.9 2.1-.9-2.1-2.1-.9 2.1-.9.9-2.1z"></path></svg>
                        </span>
                        <span class="path-tag">Ask</span>
                        <h3>CalMathics AI</h3>
                        <p>Ask a maths or calculator question and get a clear, step-by-step explanation.</p>
                        <span class="path-link">Open CalMathics AI
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </span>
                    </a>

                    <a href="{{ route('games.index') }}" class="path-card reveal" data-delay="1">
                        <span class="path-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="3"></rect><path d="M7 12h3M8.5 10.5v3M15 11h.01M18 13h.01"></path></svg>
                        </span>
                        <span class="path-tag">Practice</span>
                        <h3>Learning Games</h3>
                        <p>Five WASSCE calculator games based on real exam procedures.</p>
                        <span class="path-link">Play a game
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </span>
                    </a>

                    <a href="{{ auth()->check() ? (auth()->user()->peerProfile ? route('peer.overview') : route('peer.join')) : route('phone.register', ['source' => 'peer']) }}" class="path-card reveal" data-delay="2">
                        <span class="path-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </span>
                        <span class="path-tag">Learn together</span>
                        <h3>Peer Learning</h3>
                        <p>Find a mentor, become a mentor or join the public discussions.</p>
                        <span class="path-link">Open Peer Learning
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </span>
                    </a>
                </div>
            </div>
        </section>
        <!-- TOOLKIT CONTENTS -->
        <section class="section product" id="toolkit">
            <div class="shell product-grid">
                <div class="product-visual reveal">
                    <img src="{{ asset('calmathics-toolkit-exterior.png') }}" alt="CalMathics toolkit with a 991ES Plus scientific calculator" class="product-img">
                </div>

                <div class="product-copy reveal" data-delay="1">
                    <span class="kicker">The Toolkit</span>
                    <h2>What Is in the Toolkit?</h2>
                    <p>The toolkit contains three items:</p>

                    <ul class="check-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            <span>
                                <strong>WASSCE-aligned, topic-by-topic calculator textbook</strong>
                                Keystrokes, worked examples and exam-style practice for every syllabus topic.
                            </span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            <span>
                                <strong>Standard scientific calculator with AI access</strong>
                                The 991ES Plus used throughout CalMathics. Scan the QR code pasted on the back to open CalMathics AI and the games.
                            </span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            <span>
                                <strong>Protective bag for your calculator or tablet</strong>
                                A padded bag for the calculator or a tablet.
                            </span>
                        </li>
                    </ul>

                    <div class="product-actions">
                        <a href="{{ route('checkout') }}" class="btn btn-primary">
                            Buy the Toolkit
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                        <a href="{{ route('toolkit') }}" class="btn btn-outline">See the Full Toolkit</a>
                    </div>
                    <p class="product-note">One-time purchase. Bulk orders available for schools.</p>
                </div>
            </div>
        </section>

        <!-- DIGITAL ACCESS -->
        <section class="section-tight" id="qr-access">
            <div class="shell">
                <div class="qr-band reveal">
                    <div class="qr-copy">
                        <span class="kicker">Digital Access</span>
                        <h2>How to Access the Digital Service</h2>
                        <p>Scan the QR code pasted on the back of your calculator to open your CalMathics dashboard.</p>

                        <div class="qr-steps">
                            <div class="qr-step"><span>1</span><div><strong>Open your phone camera</strong><em>Any modern phone camera works.</em></div></div>
                            <div class="qr-step"><span>2</span><div><strong>Scan the QR code on the calculator</strong><em>The QR code is pasted on the back of the calculator.</em></div></div>
                            <div class="qr-step"><span>3</span><div><strong>Sign in and choose</strong><em>Choose a game or CalMathics AI.</em></div></div>
                        </div>

                        <div class="qr-actions">
                            <a href="{{ route('learning-resources') }}" class="btn btn-primary">Start Learning</a>
                            <a href="{{ route('checkout') }}" class="btn btn-light">Buy the Toolkit</a>
                        </div>
                    </div>

                    <div class="qr-visual" aria-hidden="true">
                        <div class="qr-frame">
                            <svg viewBox="0 0 33 33" role="img" aria-label="Illustration of the CalMathics QR code">
                                <rect width="33" height="33" rx="2" fill="#fff"/>
                                <g fill="#0B1533">
                                    <path d="M2 2h7v7H2zm1 1v5h5V3z"/><rect x="4" y="4" width="3" height="3"/>
                                    <path d="M24 2h7v7h-7zm1 1v5h5V3z"/><rect x="26" y="4" width="3" height="3"/>
                                    <path d="M2 24h7v7H2zm1 1v5h5v-5z"/><rect x="4" y="26" width="3" height="3"/>
                                    <rect x="11" y="2" width="2" height="2"/><rect x="15" y="2" width="3" height="2"/><rect x="20" y="3" width="2" height="2"/>
                                    <rect x="11" y="5" width="2" height="3"/><rect x="14" y="6" width="2" height="2"/><rect x="18" y="6" width="3" height="2"/>
                                    <rect x="11" y="10" width="2" height="2"/><rect x="14" y="9" width="3" height="2"/><rect x="19" y="10" width="2" height="2"/><rect x="23" y="11" width="3" height="2"/><rect x="28" y="10" width="3" height="2"/>
                                    <rect x="2" y="11" width="2" height="2"/><rect x="5" y="10" width="2" height="3"/><rect x="8" y="12" width="2" height="2"/>
                                    <rect x="2" y="15" width="3" height="2"/><rect x="6" y="14" width="2" height="2"/><rect x="9" y="16" width="2" height="3"/>
                                    <rect x="13" y="13" width="2" height="2"/><rect x="16" y="12" width="3" height="2"/><rect x="20" y="14" width="2" height="2"/><rect x="23" y="15" width="3" height="2"/><rect x="27" y="14" width="2" height="2"/><rect x="30" y="13" width="1" height="3"/>
                                    <rect x="12" y="17" width="3" height="2"/><rect x="16" y="16" width="2" height="3"/><rect x="19" y="18" width="3" height="2"/><rect x="23" y="19" width="2" height="2"/><rect x="26" y="18" width="3" height="2"/><rect x="30" y="18" width="1" height="2"/>
                                    <rect x="2" y="20" width="3" height="2"/><rect x="6" y="21" width="2" height="2"/><rect x="9" y="20" width="2" height="3"/>
                                    <rect x="13" y="21" width="2" height="2"/><rect x="16" y="22" width="3" height="2"/><rect x="20" y="21" width="2" height="2"/><rect x="23" y="23" width="2" height="2"/><rect x="26" y="22" width="2" height="3"/><rect x="29" y="21" width="2" height="2"/>
                                    <rect x="11" y="25" width="3" height="2"/><rect x="15" y="26" width="2" height="2"/><rect x="18" y="24" width="2" height="3"/><rect x="21" y="26" width="2" height="2"/><rect x="24" y="25" width="3" height="2"/><rect x="28" y="25" width="3" height="2"/>
                                    <rect x="11" y="29" width="2" height="2"/><rect x="14" y="29" width="3" height="2"/><rect x="18" y="29" width="2" height="2"/><rect x="21" y="30" width="3" height="1"/><rect x="25" y="29" width="2" height="2"/><rect x="28" y="29" width="3" height="2"/>
                                </g>
                            </svg>
                            <span class="qr-scan-line"></span>
                        </div>
                        <span class="qr-caption">QR code location: back of the calculator</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SCHOOL IMPACT PROGRAMS -->
        <section class="section-tight" id="programs">
            <div class="shell">
                <div class="programs-head reveal">
                    <span class="kicker">For Schools &amp; Teachers</span>
                    <h2>Our School Impact Programs</h2>
                    <p>TiME trains teachers. CONTROL + SHIFT builds JHS computational thinking.</p>
                </div>

                <div class="programs-grid">
                    <a href="{{ route('programs') }}" class="program-card reveal">
                        <div class="program-media">
                            <img src="{{ asset('images/time_workshop_for_teachers_2026.jpeg') }}" alt="TiME teacher training session" loading="lazy">
                        </div>
                        <div class="program-body">
                            <span class="program-tag">Teacher Programme</span>
                            <h3>TiME <span>Technology-Integrated Mathematics Education</span></h3>
                            <p>Calculator-led training for Senior High School mathematics teachers.</p>
                            <span class="program-link">Explore TiME
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                            </span>
                        </div>
                    </a>

                    <a href="{{ route('programs') }}" class="program-card reveal" data-delay="1">
                        <div class="program-media">
                            <img src="{{ asset('images/ctrl_shift_2026_cohort.jpeg') }}" alt="2026 CONTROL + SHIFT cohort" loading="lazy">
                        </div>
                        <div class="program-body">
                            <span class="program-tag">2026 Cohort</span>
                            <h3>CONTROL + SHIFT <span>STEM Foundations and safety AI use for JHS students</span></h3>    
                            <span class="program-link">Explore CONTROL + SHIFT
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="cta-section">
            <div class="shell">
                <div class="cta-panel reveal">
                    <div class="cta-copy">
                        <h2>Start Learning on Your Dashboard</h2>
                        <p>Ask CalMathics AI, play a game or learn with other students.</p>
                    </div>
                    <div class="cta-actions">
                        <a href="{{ route('learning-resources') }}" class="btn btn-gold">
                            Start Learning
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                        <a href="{{ route('checkout') }}" class="btn btn-ghost">Buy the Toolkit</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="site-footer" style="padding:20px 0;">
        <div class="shell">
            <div class="footer-bottom" style="justify-content:space-between;">
                <span>&copy; {{ date('Y') }} <strong>CalMathics</strong> &middot; Learn Smarter, Not Harder.</span>
                <span class="footer-badge">
                    <button type="button" class="footer-cookie" data-cookie-settings>Cookie settings</button>
                </span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            'use strict';

            /* Mobile navigation */
            var nav = document.getElementById('site-nav');
            var navToggle = document.getElementById('nav-toggle');

            if (nav && navToggle) {
                navToggle.addEventListener('click', function () {
                    var open = nav.classList.toggle('nav-open');
                    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });

                nav.querySelectorAll('.nav-menu a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        nav.classList.remove('nav-open');
                        navToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            /* Learning Resources dropdown: tap the tab to open, tap elsewhere to close */
            var dropdowns = document.querySelectorAll('.nav-dropdown');

            function closeDropdowns(except) {
                dropdowns.forEach(function (dropdown) {
                    if (dropdown !== except) {
                        dropdown.removeAttribute('open');
                    }
                });
            }

            dropdowns.forEach(function (dropdown) {
                var summary = dropdown.querySelector('summary');

                if (!summary) {
                    return;
                }

                summary.addEventListener('click', function (event) {
                    event.preventDefault();

                    var willOpen = !dropdown.hasAttribute('open');

                    closeDropdowns(dropdown);

                    if (willOpen) {
                        dropdown.setAttribute('open', '');
                    } else {
                        dropdown.removeAttribute('open');
                    }
                });
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.nav-dropdown')) {
                    closeDropdowns(null);
                }
            });

            /* Reveal on scroll */
            var revealItems = document.querySelectorAll('.reveal');

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

                revealItems.forEach(function (item) { observer.observe(item); });
            } else {
                revealItems.forEach(function (item) { item.classList.add('is-visible'); });
            }

            /* Scientific calculator demo */
            var displayEl = document.getElementById('calc-expression');
            var previewEl = document.getElementById('calc-preview');
            var historyEl = document.getElementById('calc-history');
            var modeEl = document.getElementById('calc-mode');
            var calcEl = document.getElementById('sci-calc');

            if (!displayEl || !previewEl || !calcEl) { return; }

            var expression = '';
            var degrees = true;
            var justEvaluated = false;

            function pretty(value) {
                return value.replace(/\*/g, '×').replace(/\//g, '÷').replace(/-/g, '−');
            }

            function format(value) {
                if (!isFinite(value)) { return 'Error'; }
                if (Object.is(value, -0)) { value = 0; }

                var abs = Math.abs(value);
                var output;

                if (abs !== 0 && (abs >= 1e10 || abs < 1e-6)) {
                    output = value.toExponential(6)
                        .replace(/(\.\d*?)0+e/, '$1e')
                        .replace(/\.e/, 'e')
                        .replace('e+', '×10^')
                        .replace('e-', '×10^-')
                        .replace('e', '×10^');
                } else {
                    output = String(parseFloat(value.toPrecision(12)));
                }

                return output;
            }

            function factorial(n) {
                if (n < 0 || !Number.isInteger(n) || n > 170) {
                    throw new Error('Invalid factorial');
                }
                var result = 1;
                for (var i = 2; i <= n; i++) { result *= i; }
                return result;
            }

            function applyFunction(name, argument, useDegrees) {
                var toRad = function (x) { return useDegrees ? x * Math.PI / 180 : x; };
                var fromRad = function (x) { return useDegrees ? x * 180 / Math.PI : x; };

                switch (name) {
                    case 'sin': return Math.sin(toRad(argument));
                    case 'cos': return Math.cos(toRad(argument));
                    case 'tan': return Math.tan(toRad(argument));
                    case 'asin': return fromRad(Math.asin(argument));
                    case 'acos': return fromRad(Math.acos(argument));
                    case 'atan': return fromRad(Math.atan(argument));
                    case 'log': return Math.log10(argument);
                    case 'ln': return Math.log(argument);
                    case 'sqrt':
                        if (argument < 0) { throw new Error('Invalid square root'); }
                        return Math.sqrt(argument);
                    case 'abs': return Math.abs(argument);
                    case 'exp': return Math.exp(argument);
                    default: throw new Error('Unknown function');
                }
            }

            function tokenize(input) {
                var source = input
                    .replace(/×/g, '*')
                    .replace(/÷/g, '/')
                    .replace(/−/g, '-')
                    .replace(/π/g, 'pi')
                    .replace(/√/g, 'sqrt');

                var tokens = [];
                var index = 0;

                while (index < source.length) {
                    var char = source[index];

                    if (/\s/.test(char)) { index++; continue; }

                    if (/[0-9.]/.test(char)) {
                        var numberEnd = index;
                        while (numberEnd < source.length && /[0-9.]/.test(source[numberEnd])) { numberEnd++; }
                        var number = parseFloat(source.slice(index, numberEnd));
                        if (isNaN(number)) { throw new Error('Invalid number'); }
                        tokens.push({ type: 'number', value: number });
                        index = numberEnd;
                        continue;
                    }

                    if (/[a-zA-Z]/.test(char)) {
                        var nameEnd = index;
                        while (nameEnd < source.length && /[a-zA-Z]/.test(source[nameEnd])) { nameEnd++; }
                        tokens.push({ type: 'name', value: source.slice(index, nameEnd).toLowerCase() });
                        index = nameEnd;
                        continue;
                    }

                    if ('+-*/^()!%'.indexOf(char) !== -1) {
                        tokens.push({ type: char });
                        index++;
                        continue;
                    }

                    throw new Error('Invalid character');
                }

                return tokens;
            }

            function evaluate(input, useDegrees) {
                var tokens = tokenize(input);
                var position = 0;

                function peek() { return tokens[position]; }
                function consume() { return tokens[position++]; }

                function parseExpression() {
                    var value = parseTerm();
                    while (peek() && (peek().type === '+' || peek().type === '-')) {
                        var operator = consume().type;
                        var right = parseTerm();
                        value = operator === '+' ? value + right : value - right;
                    }
                    return value;
                }

                function parseTerm() {
                    var value = parseUnary();
                    while (peek()) {
                        var token = peek();
                        if (token.type === '*' || token.type === '/') {
                            consume();
                            var right = parseUnary();
                            if (token.type === '/') {
                                if (right === 0) { throw new Error('Division by zero'); }
                                value = value / right;
                            } else {
                                value = value * right;
                            }
                        } else if (token.type === 'number' || token.type === 'name' || token.type === '(') {
                            value = value * parseUnary();
                        } else {
                            break;
                        }
                    }
                    return value;
                }

                function parseUnary() {
                    if (peek() && peek().type === '-') { consume(); return -parseUnary(); }
                    if (peek() && peek().type === '+') { consume(); return parseUnary(); }
                    return parsePower();
                }

                function parsePower() {
                    var base = parsePostfix();
                    if (peek() && peek().type === '^') {
                        consume();
                        return Math.pow(base, parseUnary());
                    }
                    return base;
                }

                function parsePostfix() {
                    var value = parsePrimary();
                    while (peek() && peek().type === '!') {
                        consume();
                        value = factorial(value);
                    }
                    return value;
                }

                function parsePrimary() {
                    var token = consume();
                    if (!token) { throw new Error('Incomplete expression'); }

                    if (token.type === 'number') { return token.value; }

                    if (token.type === '(') {
                        var grouped = parseExpression();
                        if (peek() && peek().type === ')') { consume(); }
                        return grouped;
                    }

                    if (token.type === 'name') {
                        var name = token.value;
                        if (name === 'pi') { return Math.PI; }
                        if (name === 'e') { return Math.E; }

                        var argument;
                        if (peek() && peek().type === '(') {
                            consume();
                            argument = parseExpression();
                            if (peek() && peek().type === ')') { consume(); }
                        } else {
                            argument = parseUnary();
                        }

                        return applyFunction(name, argument, useDegrees);
                    }

                    throw new Error('Unexpected token');
                }

                var result = parseExpression();
                if (position < tokens.length) { throw new Error('Unexpected input'); }
                return result;
            }

            function render() {
                displayEl.textContent = pretty(expression) || '0';
                previewEl.classList.remove('is-error');

                if (!expression) {
                    previewEl.textContent = '';
                    return;
                }

                try {
                    var value = evaluate(expression, degrees);
                    previewEl.textContent = isFinite(value) ? '= ' + format(value) : '';
                } catch (error) {
                    previewEl.textContent = '';
                }
            }

            function insert(token) {
                if (justEvaluated && /^[0-9.]$/.test(token)) { expression = ''; }
                justEvaluated = false;
                expression += token;
                render();
            }

            function clearAll() {
                expression = '';
                justEvaluated = false;
                historyEl.textContent = 'Cleared';
                render();
            }

            function removeLast() {
                justEvaluated = false;
                var match = expression.match(/(sin\(|cos\(|tan\(|log\(|ln\(|sqrt\(|abs\(|exp\(|asin\(|acos\(|atan\()$/);
                expression = match ? expression.slice(0, -match[0].length) : expression.slice(0, -1);
                render();
            }

            function equals() {
                if (!expression) { return; }

                try {
                    var value = evaluate(expression, degrees);
                    if (!isFinite(value)) { throw new Error('Not finite'); }

                    var formatted = format(value);
                    historyEl.textContent = pretty(expression) + ' = ' + formatted;
                    expression = formatted;
                    previewEl.textContent = '';
                    displayEl.textContent = pretty(expression);
                    displayEl.classList.add('bump');
                    window.setTimeout(function () { displayEl.classList.remove('bump'); }, 250);
                    justEvaluated = true;
                } catch (error) {
                    previewEl.textContent = 'Check the expression';
                    previewEl.classList.add('is-error');
                    window.setTimeout(function () { previewEl.classList.remove('is-error'); }, 1400);
                }
            }

            calcEl.querySelectorAll('[data-key]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var key = button.getAttribute('data-key');
                    if (key === 'ac') { clearAll(); return; }
                    if (key === 'del') { removeLast(); return; }
                    if (key === '=') { equals(); return; }
                    insert(key);
                });
            });

            if (modeEl) {
                modeEl.addEventListener('click', function () {
                    degrees = !degrees;
                    modeEl.textContent = degrees ? 'DEG' : 'RAD';
                    modeEl.setAttribute('aria-pressed', degrees ? 'true' : 'false');
                    render();
                });
            }

            calcEl.addEventListener('keydown', function (event) {
                if (/^[0-9.+\-*\/^()]$/.test(event.key)) {
                    event.preventDefault();
                    insert(event.key);
                } else if (event.key === 'Enter') {
                    event.preventDefault();
                    equals();
                } else if (event.key === 'Backspace') {
                    event.preventDefault();
                    removeLast();
                } else if (event.key === 'Escape') {
                    event.preventDefault();
                    clearAll();
                } else if (event.key === 'p') {
                    event.preventDefault();
                    insert('π');
                }
            });

            render();
        })();
    </script>
    <a
        href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20would%20like%20to%20know%20more%20about%20the%20toolkit."
        class="wa-float"
        target="_blank"
        rel="noopener"
        aria-label="Chat with CalMathics on WhatsApp"
    >
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.6 2 2.2 6.4 2.2 11.84c0 1.74.46 3.44 1.32 4.94L2 22l5.36-1.4a9.86 9.86 0 0 0 4.68 1.19h.01c5.43 0 9.84-4.4 9.84-9.84C21.89 6.4 17.47 2 12.04 2zm5.76 14.02c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36.19 0 .39 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.09.19-.14.31-.28.48-.14.17-.29.38-.42.51-.14.14-.28.29-.12.57.16.29.71 1.17 1.53 1.9 1.05.93 1.94 1.22 2.22 1.36.28.14.44.12.61-.07.17-.19.7-.82.89-1.1.19-.29.38-.24.64-.14.26.09 1.66.78 1.94.92.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg>
        <span>Chat on WhatsApp</span>
    </a>

    @include('components.cookie-consent')
</body>
</html>
