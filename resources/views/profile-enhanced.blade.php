<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#060D20">
    <meta name="description" content="Your CalMathics profile: learning stats, game history, strengths and account settings.">

    <title>My Profile | CalMathics</title>

    <x-seo
        title="My Profile"
        description="Your CalMathics profile: learning stats, game history, strengths and account settings."
        :noindex="true"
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
        .nav-dropdown summary { list-style: none; display: inline-flex; align-items: center; gap: 5px; padding: 9px 13px; border-radius: 9px; color: #C3CEE5; font-size: 14px; font-weight: 500; cursor: pointer; }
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
        .profile-hero {
            position: relative;
            overflow: hidden;
            padding: 52px 0 96px;
            color: #fff;
            background:
                radial-gradient(820px 460px at 78% 4%, rgba(69, 103, 183, 0.4), transparent 62%),
                radial-gradient(600px 360px at 6% 96%, rgba(212, 167, 44, 0.15), transparent 62%),
                linear-gradient(180deg, #060D20 0%, #0A1530 64%, #0B1735 100%);
        }
        .profile-hero::before {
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
        .profile-hero h1 { margin: 18px 0 12px; font-size: clamp(31px, 4vw, 46px); font-weight: 700; line-height: 1.05; letter-spacing: -0.035em; }
        .profile-hero h1 .grad { background: linear-gradient(100deg, #8FA6E8 0%, #C7D6FF 44%, #F2CA62 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero-sub { max-width: 620px; color: #A9B6D2; font-size: 15px; line-height: 1.7; }
        .hero-meta { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 18px; color: #8FA0C2; font-size: 12.5px; font-weight: 500; }
        .hero-meta span { display: inline-flex; align-items: center; gap: 7px; }
        .hero-meta strong { color: #DCE5F7; font-weight: 600; }

        /* IDENTITY */
        .profile-body { background: var(--surface); padding-bottom: 8px; }
        .identity-wrap { margin-top: -62px; position: relative; z-index: 2; }
        .identity-card {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 22px 24px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }
        .avatar-xl {
            width: 74px;
            height: 74px;
            flex-shrink: 0;
            border-radius: 21px;
            display: grid;
            place-items: center;
            font-family: 'Sora', sans-serif;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 16px 30px -16px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .identity-main { flex: 1; min-width: 0; }
        .identity-main h2 { font-size: 22px; font-weight: 700; overflow-wrap: anywhere; }
        .identity-sub { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; margin-top: 6px; font-size: 13px; color: var(--muted); }
        .identity-sub .sep { color: #C3CCDC; }
        .badge-role {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            border: 1px solid rgba(212, 167, 44, 0.32);
            background: #FFF8E4;
            color: #8B6413;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .identity-actions { display: flex; flex-wrap: wrap; gap: 8px; }

        /* LAYOUT */
        .profile-grid {
            display: grid;
            grid-template-columns: 318px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
            margin-top: 20px;
        }
        .side-stack { display: grid; gap: 14px; }
        .main-stack { display: grid; gap: 16px; }

        /* CARDS */
        .side-card, .panel, .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
        }
        .side-card { padding: 18px 20px; }
        .side-title {
            font-family: 'Sora', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 13px;
        }
        .detail-list { display: grid; gap: 11px; margin: 0; }
        .detail { display: flex; align-items: baseline; justify-content: space-between; gap: 14px; font-size: 13px; }
        .detail dt { color: var(--muted); flex-shrink: 0; }
        .detail dd { margin: 0; font-weight: 600; color: var(--ink); text-align: right; overflow-wrap: anywhere; }
        .detail dd .muted { font-weight: 500; color: var(--muted); }
        .verified-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 1px 7px;
            border-radius: 999px;
            background: #EAF7EF;
            color: #13714A;
            font-size: 10.5px;
            font-weight: 700;
        }
        .quick-links { display: grid; gap: 2px; }
        .quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 10px;
            margin: 0 -10px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            transition: background 0.2s ease, color 0.2s ease;
        }
        .quick-link:hover { background: var(--blue-soft); color: var(--blue-600); }
        .quick-link svg { color: #9AA8C4; flex-shrink: 0; }
        .quick-link:hover svg { color: var(--blue-600); }

        /* STATS */
        .stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .stat-card {
            padding: 15px 16px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
        }
        .stat-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.055em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .stat-value {
            display: flex;
            align-items: baseline;
            gap: 4px;
            margin-top: 6px;
            font-family: 'Sora', sans-serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--blue-600);
            line-height: 1.1;
        }
        .stat-value .unit { font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600; color: var(--muted); }
        .stat-note { margin-top: 4px; font-size: 11.5px; color: var(--muted); }
        .stat-card.is-gold .stat-value { color: #A8801A; }
        .stat-card.is-green .stat-value { color: #13714A; }

        /* PANELS */
        .panel { padding: 20px 22px; }
        .panel-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; margin-bottom: 15px; }
        .panel-head h2 { font-size: 16px; font-weight: 700; }
        .panel-head p { margin-top: 3px; font-size: 12.5px; color: var(--muted); }
        .panel-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .group-title {
            font-family: 'Sora', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--muted);
            padding-bottom: 9px;
            margin-bottom: 13px;
            border-bottom: 1px solid var(--line);
        }
        .breakdown { display: grid; gap: 14px; }
        .breakdown-top { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; font-size: 12.5px; font-weight: 600; }
        .breakdown-top .pct { color: var(--blue-600); font-family: 'Sora', sans-serif; font-size: 13px; }
        .track { height: 8px; margin-top: 6px; border-radius: 999px; background: #EDF1F8; overflow: hidden; }
        .track-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--blue-600), var(--blue-bright)); }
        .track-fill.is-gold { background: linear-gradient(90deg, var(--gold), var(--gold-bright)); }
        .breakdown-meta { margin-top: 5px; font-size: 11.5px; color: var(--muted); }

        .focus-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 18px; padding-top: 17px; border-top: 1px solid var(--line); }
        .focus-box h3 {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .chip-row { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 9px; }
        .chip { padding: 5px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .chip.strength { background: #EAF7EF; color: #13714A; }
        .chip.focus { background: #FFF6E4; color: #8B6413; }
        .focus-empty { margin-top: 8px; font-size: 12px; color: var(--muted); }

        /* RECENT SESSIONS */
        .session-list { display: grid; }
        .session-row {
            display: grid;
            grid-template-columns: 36px minmax(0, 1fr) auto;
            gap: 12px;
            align-items: center;
            padding: 11px 0;
            border-top: 1px solid var(--line);
        }
        .session-row:first-child { border-top: 0; padding-top: 1px; }
        .session-row:last-child { padding-bottom: 1px; }
        .session-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--blue-soft);
            font-size: 15px;
        }
        .session-name { font-size: 13.5px; font-weight: 600; overflow-wrap: anywhere; }
        .session-meta { margin-top: 2px; font-size: 11.5px; color: var(--muted); }
        .session-score { text-align: right; min-width: 86px; }
        .session-score strong { font-family: 'Sora', sans-serif; font-size: 14.5px; color: var(--ink); }
        .session-score strong .of { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; color: var(--muted); }
        .session-score .status { display: block; font-size: 10.5px; font-weight: 600; margin-top: 1px; }
        .status.done { color: #13714A; }
        .status.progress { color: #A8801A; }
        .mini-track { width: 100%; height: 4px; margin-top: 5px; border-radius: 999px; background: #EDF1F8; overflow: hidden; }
        .mini-track span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--gold), var(--gold-bright)); }

        .empty {
            padding: 18px;
            border: 1px dashed #D8E1F0;
            border-radius: 12px;
            background: var(--surface);
            font-size: 12.5px;
            color: var(--muted);
            text-align: center;
        }

        /* ACCOUNT SETTINGS */
        .account-section { padding: 34px 0 76px; background: var(--surface); }
        .section-head { margin-bottom: 16px; }
        .section-head h2 { font-size: 23px; font-weight: 700; }
        .section-head p { margin-top: 4px; font-size: 13px; color: var(--muted); }
        .account-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-items: start; }
        .card { padding: 22px 24px; }
        .card h3 { font-size: 16px; font-weight: 700; }
        .card-sub { margin-top: 4px; font-size: 12.5px; color: var(--muted); }

        .form-grid { display: grid; gap: 13px; margin-top: 17px; }
        .field label { display: block; margin-bottom: 5px; font-size: 12px; font-weight: 600; color: var(--ink); }
        .field input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #D7DFEC;
            border-radius: 9px;
            background: #fff;
            color: var(--ink);
            font-family: inherit;
            font-size: 13.5px;
            line-height: 1.4;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .field input:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.14);
        }
        .field .hint { margin-top: 5px; font-size: 11.5px; color: var(--muted); }
        .field-error { margin-top: 5px; font-size: 11.5px; font-weight: 500; color: #B3261E; }
        .form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 3px; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .btn:active { transform: translateY(1px); }
        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--blue), var(--blue-600));
            box-shadow: 0 10px 20px -12px rgba(52, 84, 158, 0.9);
        }
        .btn-primary:hover { box-shadow: 0 14px 24px -12px rgba(52, 84, 158, 1); }
        .btn-gold {
            color: #3D2C05;
            background: linear-gradient(135deg, var(--gold-bright), var(--gold));
            box-shadow: 0 10px 20px -12px rgba(212, 167, 44, 0.9);
        }
        .btn-ghost {
            color: var(--ink);
            background: #fff;
            border-color: #D7DFEC;
        }
        .btn-ghost:hover { background: var(--surface); border-color: #C3CFE4; }
        .btn-danger {
            color: #fff;
            background: #B3261E;
            box-shadow: 0 10px 20px -12px rgba(179, 38, 30, 0.8);
        }
        .btn-danger:hover { background: #9C2019; }
        .saved { font-size: 12px; font-weight: 600; color: #13714A; }

        .danger-card { margin-top: 16px; border-color: #F0D5D1; background: #FFFCFB; }
        .danger-card h3 { color: #9C2019; }
        .danger-card .card-sub { max-width: 760px; }
        .danger-details { margin-top: 14px; }
        .danger-details summary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 700;
            color: #9C2019;
            list-style: none;
        }
        .danger-details summary::-webkit-details-marker { display: none; }
        .danger-details summary::before { content: '+'; font-size: 15px; line-height: 1; }
        .danger-details[open] summary::before { content: '\2212'; }
        .danger-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 10px;
            margin-top: 12px;
            padding: 14px;
            border: 1px solid #F0D5D1;
            border-radius: 11px;
            background: #fff;
            max-width: 560px;
        }
        .danger-form .field { flex: 1 1 220px; }

        /* FOOTER */
        .site-footer { padding: 34px 0; border-top: 1px solid rgba(255, 255, 255, 0.07); background: var(--navy-950); color: #8C9AB8; }
        .footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; font-size: 12.5px; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 16px; }
        .footer-links a:hover { color: #fff; }

        /* RESPONSIVE */
        @media (max-width: 980px) {
            .profile-grid { grid-template-columns: minmax(0, 1fr); }
            .main-stack { order: -1; }
            .side-stack { grid-template-columns: 1fr 1fr; }
            .side-stack .side-card:last-child { grid-column: 1 / -1; }
            .quick-links { grid-template-columns: 1fr 1fr; }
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

            .identity-card { flex-wrap: wrap; }
            .identity-actions { width: 100%; }
            .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .panel-cols { grid-template-columns: minmax(0, 1fr); gap: 18px; }
            .account-grid { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 640px) {
            .shell { padding: 0 18px; }
            .profile-hero { padding: 40px 0 90px; }
            .hero-sub { font-size: 14px; }
            .identity-wrap { margin-top: -58px; }
            .identity-card { padding: 18px; gap: 14px; border-radius: 16px; }
            .avatar-xl { width: 60px; height: 60px; border-radius: 17px; font-size: 21px; }
            .identity-main h2 { font-size: 19px; }
            .identity-actions .btn { flex: 1 1 auto; }
            .side-stack { grid-template-columns: minmax(0, 1fr); }
            .quick-links { grid-template-columns: 1fr 1fr; }
            .panel { padding: 18px; }
            .focus-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
            .session-row { grid-template-columns: 32px minmax(0, 1fr); }
            .session-score { grid-column: 2; display: flex; align-items: center; gap: 8px; text-align: left; min-width: 0; margin-top: -4px; }
            .session-score .mini-track { flex: 1; max-width: 120px; margin-top: 0; }
            .session-score .status { display: inline; }
            .account-section { padding: 28px 0 56px; }
            .card { padding: 20px 18px; }
            .section-head h2 { font-size: 20px; }
        }
        @media (max-width: 420px) {
            .quick-links { grid-template-columns: minmax(0, 1fr); }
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
                        @if($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="" class="user-avatar" style="object-fit:cover;">
                        @else
                            <span class="user-avatar" aria-hidden="true">{{ $initials }}</span>
                        @endif
                        <span class="user-name">{{ $user->name }}</span>
                    </span>
                    <a href="{{ route('profile') }}" class="nav-login" aria-current="page">Profile</a>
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
        <section class="profile-hero">
            <div class="shell">
                <div class="hero-copy">
                    <span class="eyebrow"><span class="dot" aria-hidden="true"></span> Your account</span>
                    <h1>Your learning <span class="grad">profile</span>.</h1>
                    <p class="hero-sub">
                        Track how far you have come, see where to focus next, and keep your
                        CalMathics account details up to date.
                    </p>
                    <div class="hero-meta">
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            <strong>{{ ucfirst($user->role ?: 'student') }}</strong>
                        </span>
                        @if ($user->school_name)
                            <span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"></path><path d="M5 21V8l7-5 7 5v13"></path><path d="M9 21v-6h6v6"></path></svg>
                                <strong>{{ $user->school_name }}</strong>
                            </span>
                        @endif
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
                            Member since <strong>{{ $user->created_at?->format('M Y') ?? '—' }}</strong>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <div class="profile-body">
            <div class="shell identity-wrap">
                <div class="identity-card">
                    @if($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}'s profile picture" class="avatar-xl" style="object-fit:cover;">
                    @else
                        <div class="avatar-xl" aria-hidden="true">{{ $initials }}</div>
                    @endif
                    <div class="identity-main">
                        <h2>{{ $user->name }}</h2>
                        <div class="identity-sub">
                            <span class="badge-role">{{ ucfirst($user->role ?: 'student') }}</span>
                            @if ($user->school_name)
                                <span>{{ $user->school_name }}</span>
                                <span class="sep" aria-hidden="true">•</span>
                            @endif
                            <span>{{ $user->email ?: 'No email on file' }}</span>
                        </div>
                    </div>
                    <div class="identity-actions">
                        <a href="{{ route('dashboard') }}" class="btn btn-ghost">Dashboard</a>
                        <a href="{{ route('games.index') }}" class="btn btn-ghost">Play a game</a>
                        <a href="#account-settings" class="btn btn-primary">Account settings</a>
                    </div>
                </div>

                <div class="profile-grid">
                    <aside class="side-stack">
                        <div class="side-card">
                            <div class="side-title">Account details</div>
                            <dl class="detail-list">
                                <div class="detail">
                                    <dt>Email</dt>
                                    <dd>{{ $user->email ?: '—' }}</dd>
                                </div>
                                <div class="detail">
                                    <dt>Phone</dt>
                                    <dd>
                                        @if ($user->full_phone)
                                            {{ $user->full_phone }}
                                        @else
                                            <span class="muted">Not added</span>
                                        @endif
                                        @if ($user->phone_verified_at)
                                            <span class="verified-tag">Verified</span>
                                        @endif
                                    </dd>
                                </div>
                                <div class="detail">
                                    <dt>School</dt>
                                    <dd>
                                        @if ($user->school_name)
                                            {{ $user->school_name }}
                                        @else
                                            <span class="muted">Not added</span>
                                        @endif
                                    </dd>
                                </div>
                                <div class="detail">
                                    <dt>Member since</dt>
                                    <dd>{{ $user->created_at?->format('j M Y') ?? '—' }}</dd>
                                </div>
                                <div class="detail">
                                    <dt>Last login</dt>
                                    <dd>{{ $user->last_login_at?->diffForHumans() ?? 'This is your first visit' }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="side-card">
                            <div class="side-title">Learning snapshot</div>
                            <dl class="detail-list">
                                <div class="detail">
                                    <dt>Day streak</dt>
                                    <dd>{{ $stats['streak'] }} {{ \Illuminate\Support\Str::plural('day', $stats['streak']) }}</dd>
                                </div>
                                <div class="detail">
                                    <dt>Questions attempted</dt>
                                    <dd>{{ number_format($stats['questions_attempted']) }}</dd>
                                </div>
                                <div class="detail">
                                    <dt>Challenges</dt>
                                    <dd>{{ $stats['challenges_won'] }}W / {{ $stats['challenges_played'] }} played</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="side-card">
                            <div class="side-title">Jump to</div>
                            <div class="quick-links">
                                <a href="{{ route('dashboard') }}" class="quick-link">
                                    Dashboard
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"></path></svg>
                                </a>
                                <a href="{{ route('games.index') }}" class="quick-link">
                                    Games hub
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"></path></svg>
                                </a>
                                <a href="{{ url('/ai-tutor') }}" class="quick-link">
                                    AI Tutor
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"></path></svg>
                                </a>
                                <a href="#account-settings" class="quick-link">
                                    Account settings
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"></path></svg>
                                </a>
                            </div>
                        </div>
                    </aside>

                    <div class="main-stack">
                        <div class="stat-grid">
                            <div class="stat-card">
                                <div class="stat-label">Games played</div>
                                <div class="stat-value">{{ number_format($stats['games_played']) }}</div>
                                <div class="stat-note">Sessions started</div>
                            </div>
                            <div class="stat-card is-gold">
                                <div class="stat-label">Best score</div>
                                <div class="stat-value">{{ $stats['best_score'] }}<span class="unit">correct</span></div>
                                <div class="stat-note">Your highest single game</div>
                            </div>
                            <div class="stat-card is-green">
                                <div class="stat-label">Accuracy</div>
                                <div class="stat-value">
                                    @if ($stats['accuracy'] !== null)
                                        {{ $stats['accuracy'] }}<span class="unit">%</span>
                                    @else
                                        &mdash;
                                    @endif
                                </div>
                                <div class="stat-note">
                                    {{ $stats['accuracy'] !== null ? 'Average across games' : 'Play a game to unlock' }}
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-label">Challenges won</div>
                                <div class="stat-value">
                                    {{ $stats['challenges_won'] }}
                                    <span class="unit">/ {{ $stats['challenges_played'] }}</span>
                                </div>
                                <div class="stat-note">Head-to-head record</div>
                            </div>
                        </div>

                        <section class="panel" aria-labelledby="performance-title">
                            <div class="panel-head">
                                <div>
                                    <h2 id="performance-title">Performance breakdown</h2>
                                    <p>How you perform in each game and subject.</p>
                                </div>
                            </div>

                            <div class="panel-cols">
                                <div>
                                    <div class="group-title">By game</div>
                                    @if ($byGame === [])
                                        <div class="empty">No games played yet. Your breakdown appears after your first session.</div>
                                    @else
                                        <div class="breakdown">
                                            @foreach ($byGame as $game)
                                                <div class="breakdown-row">
                                                    <div class="breakdown-top">
                                                        <span>{{ $game['label'] }}</span>
                                                        <span class="pct">{{ $game['accuracy'] !== null ? $game['accuracy'] . '%' : '—' }}</span>
                                                    </div>
                                                    <div class="track">
                                                        <div class="track-fill" style="width: {{ $game['accuracy'] ?? 0 }}%"></div>
                                                    </div>
                                                    <div class="breakdown-meta">
                                                        {{ $game['sessions'] }} {{ \Illuminate\Support\Str::plural('session', $game['sessions']) }}
                                                        &middot; best {{ $game['best'] }}/{{ $game['total'] }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <div class="group-title">By subject</div>
                                    @if ($bySubject === [])
                                        <div class="empty">Subject accuracy is calculated from your game history.</div>
                                    @else
                                        <div class="breakdown">
                                            @foreach ($bySubject as $subject)
                                                <div class="breakdown-row">
                                                    <div class="breakdown-top">
                                                        <span>{{ $subject['label'] }}</span>
                                                        <span class="pct">{{ $subject['accuracy'] !== null ? $subject['accuracy'] . '%' : '—' }}</span>
                                                    </div>
                                                    <div class="track">
                                                        <div class="track-fill is-gold" style="width: {{ $subject['accuracy'] ?? 0 }}%"></div>
                                                    </div>
                                                    <div class="breakdown-meta">
                                                        {{ $subject['sessions'] }} {{ \Illuminate\Support\Str::plural('session', $subject['sessions']) }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="focus-grid">
                                <div class="focus-box">
                                    <h3>Strengths</h3>
                                    @if ($strengths !== [])
                                        <div class="chip-row">
                                            @foreach ($strengths as $strength)
                                                <span class="chip strength">{{ $strength }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="focus-empty">Your strongest topics will be highlighted as you play.</p>
                                    @endif
                                </div>
                                <div class="focus-box">
                                    <h3>Focus next</h3>
                                    @if ($focusAreas !== [])
                                        <div class="chip-row">
                                            @foreach ($focusAreas as $area)
                                                <span class="chip focus">{{ $area }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="focus-empty">Keep practising to reveal the topics to revise.</p>
                                    @endif
                                </div>
                            </div>
                        </section>

                        <section class="panel" aria-labelledby="recent-title">
                            <div class="panel-head">
                                <div>
                                    <h2 id="recent-title">Recent activity</h2>
                                    <p>Your latest game sessions.</p>
                                </div>
                                <a href="{{ route('games.index') }}" class="btn btn-ghost">Play again</a>
                            </div>

                            @if ($recentSessions === [])
                                <div class="empty">No sessions yet. Start a game and your progress will show up here.</div>
                            @else
                                <div class="session-list">
                                    @foreach ($recentSessions as $session)
                                        <div class="session-row">
                                            <div class="session-icon" aria-hidden="true">
                                                {{ $session['game'] === 'Chief Examiner' ? '⚖️' : ($session['game'] === 'The Calculator Keyboard' ? '⌨️' : '🔎') }}
                                            </div>
                                            <div>
                                                <div class="session-name">{{ $session['game'] }}</div>
                                                <div class="session-meta">
                                                    {{ $session['subject'] }} &middot; {{ $session['level'] }}
                                                    @if ($session['date'])
                                                        &middot; {{ \Illuminate\Support\Carbon::parse($session['date'])->diffForHumans() }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="session-score">
                                                <strong>{{ $session['score'] }}<span class="of">/{{ $session['total'] }}</span></strong>
                                                <span class="status {{ $session['completed'] ? 'done' : 'progress' }}">
                                                    {{ $session['completed'] ? 'Completed' : 'In progress' }}
                                                </span>
                                                <div class="mini-track" aria-hidden="true">
                                                    <span style="width: {{ $session['percent'] }}%"></span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <section class="account-section" id="account-settings">
            <div class="shell">
                <div class="section-head">
                    <h2>Account settings</h2>
                    <p>Update your details, secure your account, or manage your data.</p>
                </div>

                <div class="account-grid">
                    <div class="card" style="grid-column: 1 / -1;">
                        <h3>Profile picture</h3>
                        <p class="card-sub">Add a photo of yourself. It appears on your profile and account menus.</p>

                        <div class="form-grid" style="grid-template-columns:auto minmax(0, 1fr); align-items:center; margin-top:14px;">
                            <div class="avatar-xl" id="avatar-preview-wrap" style="width:64px;height:64px;border-radius:18px;overflow:hidden;">
                                @if($user->avatarUrl())
                                    <img src="{{ $user->avatarUrl() }}" id="avatar-preview" alt="Current profile picture" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;">
                                @else
                                    <span id="avatar-preview" style="display:grid;place-items:center;width:100%;height:100%;">{{ $initials }}</span>
                                @endif
                            </div>
                            <div>
                                <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="form-actions" style="margin-top:0;">
                                    @csrf
                                    <input type="file" name="avatar" id="avatar-input" accept="image/jpeg,image/png,image/webp" required style="font-size:12.5px;">
                                    <button type="submit" class="btn btn-primary">Upload picture</button>
                                    @if($user->avatar_path)
                                        <button type="submit" form="remove-avatar-form" class="btn btn-ghost">Remove</button>
                                    @endif
                                </form>
                                <p class="hint" style="margin-top:6px;">JPG, PNG or WebP &middot; up to 2 MB.</p>
                                @error('avatar') <p class="field-error">{{ $message }}</p> @enderror
                                @if(session('status'))
                                    <p class="saved" style="margin-top:6px;">{{ session('status') }}</p>
                                @endif
                            </div>
                        </div>

                        @if($user->avatar_path)
                            <form id="remove-avatar-form" method="POST" action="{{ route('profile.avatar.remove') }}" hidden>@csrf</form>
                        @endif
                    </div>

                    <div class="card">
                        <h3>Profile information</h3>
                        <p class="card-sub">Keep your name, school and email address current.</p>
                        <livewire:profile.update-profile-information-form />
                    </div>

                    <div class="card">
                        <h3>Update password</h3>
                        <p class="card-sub">Use a long, unique password to keep your account secure.</p>
                        <livewire:profile.update-password-form />
                    </div>
                </div>

                <div class="card danger-card">
                    <h3>Delete account</h3>
                    <p class="card-sub">
                        Once your account is deleted, all of your resources and data will be permanently removed.
                        Before deleting your account, please download any data or information that you wish to retain.
                    </p>
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer" style="padding:16px 0;">
        <div class="shell footer-inner">
            <span>&copy; {{ date('Y') }} <strong style="color:#fff;">CalMathics</strong> &middot; Learn Smarter, Not Harder.</span>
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

            const avatarInput = document.getElementById('avatar-input');
            const previewWrap = document.getElementById('avatar-preview-wrap');

            if (avatarInput && previewWrap) {
                avatarInput.addEventListener('change', function () {
                    if (!avatarInput.files || !avatarInput.files[0]) {
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function (event) {
                        previewWrap.innerHTML = '';
                        const img = document.createElement('img');
                        img.src = event.target.result;
                        img.alt = 'Preview of your new profile picture';
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = 'inherit';
                        previewWrap.appendChild(img);
                    };

                    reader.readAsDataURL(avatarInput.files[0]);
                });
            }
        })();
    </script>
    @include('components.cookie-consent')
</body>
</html>
