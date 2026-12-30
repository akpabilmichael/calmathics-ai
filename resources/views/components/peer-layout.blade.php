@props([
    'title' => 'Peer Learning',
    'description' => '',
    'active' => '',
    'minimal' => false,
])

@php
    $peerProfile = auth()->user()?->peerProfile;
    $displayName = $peerProfile?->display_name ?: (auth()->user()?->name ?? 'Student');
    $avatar = $peerProfile?->initials ?: strtoupper(mb_substr($displayName, 0, 1));
    $navItems = [
        ['key' => 'home', 'label' => 'Home', 'route' => url('/'), 'available' => true],
    ];

    if ($peerProfile) {
        $navItems = array_merge($navItems, [
            ['key' => 'overview', 'label' => 'Overview', 'route' => route('peer.overview'), 'available' => true],
            ['key' => 'mentors', 'label' => 'Find a Mentor', 'route' => route('peer.mentors.index'), 'available' => true],
            ['key' => 'mentor-apply', 'label' => 'Be a Mentor', 'route' => route('peer.mentor.apply'), 'available' => true],
            ['key' => 'questions', 'label' => 'Public Discussions', 'route' => route('peer.questions.index'), 'available' => true],
            ['key' => 'mentoring', 'label' => 'My Mentoring', 'route' => route('peer.mentoring.index'), 'available' => true],
            ['key' => 'achievements', 'label' => 'Achievements', 'route' => route('peer.achievements.index'), 'available' => true],
            ['key' => 'profile', 'label' => 'My Profile', 'route' => route('peer.profile'), 'available' => true],
        ]);
    } else {
        $navItems = array_merge($navItems, [
            ['key' => 'questions', 'label' => 'Public Discussions', 'route' => route('peer.questions.index'), 'available' => true],
            ['key' => 'join', 'label' => 'Join Peer Learning', 'route' => route('peer.join'), 'available' => true],
        ]);
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description !== '' ? $description : 'CalMathics Peer Learning — learn together, lift others.' }}">

    <title>{{ $title }} | CalMathics Peer Learning</title>

    <x-seo
        :title="$title.' | CalMathics Peer Learning'"
        :description="$description !== '' ? $description : 'CalMathics Peer Learning — learn together, lift others.'"
        :keywords="['Peer Learning Ghana', 'SHS peer mentoring', 'CalMathics study groups']"
        :noindex="true"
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
            --success-line: #B9E4CF;
            --danger: #8A2C1D;
            --danger-bg: #FFF4F1;
            --danger-line: #F3C9C2;
            --warning: #8A5A08;
            --warning-bg: #FFF8E4;
            --warning-line: #F3E3B4;
            --shadow: 0 30px 60px -44px rgba(9, 20, 45, 0.55);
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
        :focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }

        .peer-shell { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 26px; }

        .peer-skip {
            position: absolute; left: 16px; top: -70px; z-index: 300;
            padding: 10px 16px; border-radius: 9px;
            background: var(--gold-bright); color: #231A05; font-weight: 800;
            transition: top 0.2s ease;
        }
        .peer-skip:focus { top: 12px; }

        /* Top bar */
        .peer-topbar {
            position: sticky; top: 0; z-index: 110;
            background: rgba(6, 13, 32, 0.97);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .peer-topbar-inner { min-height: 68px; display: flex; align-items: center; gap: 16px; }
        .peer-brand { display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .peer-brand-mark {
            width: 37px; height: 37px; border-radius: 11px; display: grid; place-items: center; color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 12px 24px -12px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .peer-brand-name { font-family: 'Sora', sans-serif; font-size: 18px; font-weight: 700; color: #fff; letter-spacing: -0.02em; }
        .peer-brand-name .gold { color: var(--gold-bright); }
        .peer-module-tag {
            display: inline-flex; align-items: center; padding: 4px 8px; border-radius: 999px;
            border: 1px solid rgba(242, 202, 98, 0.35); background: rgba(242, 202, 98, 0.12);
            color: var(--gold-bright); font-size: 9px; font-weight: 800;
            letter-spacing: 0.11em; text-transform: uppercase; white-space: nowrap;
        }

        .peer-user { display: flex; align-items: center; gap: 9px; margin-left: auto; }
        .peer-user-avatar {
            width: 31px; height: 31px; border-radius: 50%; display: grid; place-items: center;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
            color: #fff; font-size: 10.5px; font-weight: 800; flex-shrink: 0;
        }
        .peer-user-name { max-width: 170px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #DCE5F7; font-size: 12.5px; font-weight: 600; }
        .peer-profile-link {
            padding: 8px 11px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.16);
            color: #C3CEE5; font-size: 12px; font-weight: 600;
        }
        .peer-profile-link:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .peer-logout {
            padding: 8px 11px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent; color: #C3CEE5; font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .peer-logout:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .peer-logout-form { margin: 0; }
        .peer-notify {
            position: relative; width: 34px; height: 34px; border-radius: 9px;
            display: grid; place-items: center; color: #C3CEE5;
            border: 1px solid rgba(255, 255, 255, 0.14); background: rgba(255, 255, 255, 0.04);
        }
        .peer-notify:hover { background: rgba(255, 255, 255, 0.09); color: #fff; }
        .peer-notify svg { width: 17px; height: 17px; }
        .peer-notify-count {
            position: absolute; top: -5px; right: -5px; min-width: 17px; height: 17px;
            padding: 0 4px; border-radius: 999px; display: grid; place-items: center;
            background: var(--gold); color: #231A05; font-size: 9.5px; font-weight: 800;
            border: 2px solid var(--navy-950);
        }

        .peer-menu-toggle {
            display: none; width: 40px; height: 40px; border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.16); background: rgba(255, 255, 255, 0.05);
            color: #fff; cursor: pointer; place-items: center;
        }

        /* Nav */
        .peer-navbar { background: #fff; border-bottom: 1px solid var(--line); }
        .peer-nav-links { display: flex; align-items: center; gap: 2px; overflow-x: auto; scrollbar-width: none; }
        .peer-nav-links::-webkit-scrollbar { display: none; }
        .peer-nav-link {
            display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
            padding: 13px 11px; border-bottom: 2px solid transparent;
            color: var(--muted); font-size: 12.5px; font-weight: 600;
            transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }
        .peer-nav-link:hover { color: var(--blue-600); background: #FAFBFE; }
        .peer-nav-link.is-active { color: var(--blue-600); border-bottom-color: var(--gold); }
        .peer-nav-link.is-soon { color: #98A4BA; cursor: default; }
        .peer-nav-link.is-soon:hover { background: transparent; color: #98A4BA; }
        .peer-nav-link em {
            font-style: normal; font-size: 8.5px; font-weight: 800; letter-spacing: 0.06em;
            text-transform: uppercase; padding: 2px 5px; border-radius: 999px;
            background: #F1F4F9; border: 1px solid #E3E8F1; color: #8996AC;
        }

        /* Page */
        .peer-main { min-height: calc(100vh - 160px); padding: 30px 0 56px; }
        .peer-page-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
        .peer-eyebrow {
            display: inline-flex; align-items: center; gap: 7px;
            color: var(--blue-600); font-size: 10px; font-weight: 800;
            letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 7px;
        }
        .peer-eyebrow::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--gold); }
        .peer-title { font-size: clamp(25px, 3vw, 33px); }
        .peer-subtitle { margin-top: 6px; max-width: 760px; color: var(--muted); font-size: 13.5px; }
        .peer-head-actions { display: flex; flex-wrap: wrap; gap: 8px; }

        /* Cards and layout */
        .peer-card { background: #fff; border: 1px solid var(--line); border-radius: 17px; box-shadow: var(--shadow); }
        .peer-card + .peer-card { margin-top: 18px; }
        .peer-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 19px; border-bottom: 1px solid var(--line); }
        .peer-card-title { font-size: 15.5px; }
        .peer-card-sub { margin-top: 3px; color: var(--muted); font-size: 12px; }
        .peer-card-link { color: var(--blue-600); font-size: 12px; font-weight: 700; }
        .peer-card-link:hover { color: var(--blue); text-decoration: underline; }
        .peer-card-body { padding: 19px; }
        .peer-card-foot { padding: 13px 19px; border-top: 1px solid var(--line); background: #FBFCFE; border-radius: 0 0 17px 17px; }

        .peer-grid { display: grid; gap: 16px; }
        .peer-grid--2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .peer-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .peer-grid--sidebar { grid-template-columns: minmax(0, 1.62fr) minmax(0, 1fr); align-items: start; }
        .peer-stack { display: grid; gap: 14px; }

        .peer-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        .peer-stat {
            position: relative; overflow: hidden; padding: 15px 16px;
            background: #fff; border: 1px solid var(--line); border-radius: 14px;
            box-shadow: 0 16px 34px -34px rgba(9, 20, 45, 0.45);
        }
        .peer-stat::before { content: ''; position: absolute; inset: 0 auto 0 0; width: 3px; background: linear-gradient(180deg, var(--blue-bright), var(--blue)); }
        .peer-stat--gold::before { background: linear-gradient(180deg, var(--gold-bright), var(--gold)); }
        .peer-stat-label { color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; }
        .peer-stat-value { margin-top: 4px; font-family: 'Sora', sans-serif; font-size: 25px; font-weight: 700; letter-spacing: -0.03em; }
        .peer-stat-note { margin-top: 1px; color: var(--muted); font-size: 11px; }

        /* Buttons */
        .peer-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            min-height: 42px; padding: 9px 15px; border-radius: 9px;
            border: 1px solid transparent; font-size: 12.5px; font-weight: 800;
            cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .peer-btn:hover { transform: translateY(-1px); }
        .peer-btn svg { width: 15px; height: 15px; }
        .peer-btn--primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 14px 28px -18px rgba(69, 103, 183, 0.95); }
        .peer-btn--gold { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; box-shadow: 0 14px 28px -18px rgba(212, 167, 44, 0.9); }
        .peer-btn--outline { background: #fff; border-color: #C9D3E6; color: var(--blue-600); }
        .peer-btn--outline:hover { background: var(--blue-soft); border-color: #B9C8EA; }
        .peer-btn--quiet { background: #F4F6FA; border-color: var(--line); color: var(--muted); }
        .peer-btn--danger { background: var(--danger-bg); border-color: var(--danger-line); color: var(--danger); }
        .peer-btn--small { min-height: 34px; padding: 6px 10px; font-size: 11.5px; border-radius: 8px; }
        .peer-btn--block { width: 100%; }

        /* Pills and badges */
        .peer-pill {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 9px;
            border-radius: 999px; font-size: 10.5px; font-weight: 800;
            letter-spacing: 0.02em; white-space: nowrap;
            background: #F3F5F9; border: 1px solid var(--line); color: var(--muted);
        }
        .peer-pill--success { background: var(--success-bg); border-color: var(--success-line); color: var(--success); }
        .peer-pill--warning { background: var(--warning-bg); border-color: var(--warning-line); color: var(--warning); }
        .peer-pill--danger { background: var(--danger-bg); border-color: var(--danger-line); color: var(--danger); }
        .peer-pill--info { background: var(--blue-soft); border-color: #DCE6FB; color: var(--blue-600); }
        .peer-pill--gold { background: #FFF9E8; border-color: #F3E3B4; color: #7A5505; }

        /* Alerts */
        .peer-alert { padding: 12px 14px; border-radius: 11px; font-size: 12.5px; font-weight: 600; margin-bottom: 16px; }
        .peer-alert--success { background: var(--success-bg); border: 1px solid var(--success-line); color: var(--success); }
        .peer-alert--danger { background: var(--danger-bg); border: 1px solid var(--danger-line); color: var(--danger); }
        .peer-alert--info { background: var(--blue-soft); border: 1px solid #DCE6FB; color: #2C4472; }
        .peer-alert--warning { background: var(--warning-bg); border: 1px solid var(--warning-line); color: var(--warning); }
        .peer-alert ul { margin: 6px 0 0; padding-left: 18px; }

        /* Forms */
        .peer-field { display: grid; gap: 6px; }
        .peer-field + .peer-field { margin-top: 14px; }
        .peer-field label, .peer-label { color: var(--ink); font-size: 12px; font-weight: 800; }
        .peer-field .peer-label-note { color: var(--muted); font-size: 11px; font-weight: 500; }
        .peer-field input[type="text"],
        .peer-field input[type="email"],
        .peer-field input[type="tel"],
        .peer-field input[type="date"],
        .peer-field input[type="file"],
        .peer-field select,
        .peer-field textarea {
            width: 100%; min-height: 44px; padding: 10px 12px;
            border: 1px solid #CFD8E8; border-radius: 9px;
            background: #FBFCFE; color: var(--ink); font-size: 13.5px;
            outline: none; transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .peer-field textarea { min-height: 110px; resize: vertical; }
        .peer-field input:focus, .peer-field select:focus, .peer-field textarea:focus {
            border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13);
        }
        .peer-field input.is-invalid, .peer-field select.is-invalid, .peer-field textarea.is-invalid {
            border-color: #D48A7E; background: #FFF9F7;
        }
        .peer-help { color: var(--muted); font-size: 11.5px; }
        .peer-error { color: var(--danger); font-size: 11.5px; font-weight: 600; }
        .peer-form-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 18px; }
        .peer-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .peer-form-grid .peer-field + .peer-field { margin-top: 0; }
        .peer-form-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .peer-span-2 { grid-column: 1 / -1; }

        .peer-check-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
        .peer-check {
            display: flex; align-items: flex-start; gap: 9px; padding: 10px 11px;
            border: 1px solid #DCE4F1; border-radius: 9px; background: #FBFCFE;
            color: var(--ink); font-size: 12.5px; font-weight: 600; cursor: pointer;
        }
        .peer-check:hover { border-color: #BFCEE8; background: #F7FAFF; }
        .peer-check input { margin: 2px 0 0; accent-color: var(--blue); flex-shrink: 0; }
        .peer-check span { line-height: 1.4; }
        .peer-check small { display: block; margin-top: 2px; color: var(--muted); font-size: 10.5px; font-weight: 500; }
        .peer-subject-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }

        .peer-note {
            padding: 12px 14px; border-radius: 11px; background: #F8FAFF;
            border: 1px solid #E4EAF5; color: #43506A; font-size: 12.5px; line-height: 1.65;
        }
        .peer-note--gold { background: #FFF9E8; border-color: #F3E3B4; color: #6B4A08; }
        .peer-note--danger { background: var(--danger-bg); border-color: var(--danger-line); color: var(--danger); }
        .peer-note strong { color: inherit; }

        /* Misc */
        .peer-muted { color: var(--muted); font-size: 12px; }
        .peer-divider { height: 1px; background: var(--line); margin: 16px 0; }
        .peer-list { display: grid; gap: 9px; }
        .peer-list-item { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 11px 0; border-bottom: 1px solid #EDF1F8; }
        .peer-list-item:last-child { border-bottom: 0; padding-bottom: 0; }
        .peer-list-item:first-child { padding-top: 0; }
        .peer-list-title { font-size: 13px; font-weight: 700; }
        .peer-list-meta { margin-top: 2px; color: var(--muted); font-size: 11.5px; }
        .peer-empty { padding: 26px 16px; text-align: center; color: var(--muted); font-size: 12.5px; }
        .peer-empty strong { display: block; color: var(--ink); font-size: 13.5px; margin-bottom: 4px; }
        .peer-tag-row { display: flex; flex-wrap: wrap; gap: 6px; }
        .peer-tag {
            display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 999px;
            background: var(--blue-soft); border: 1px solid #DCE6FB; color: var(--blue-600);
            font-size: 10.5px; font-weight: 700;
        }
        .peer-avatar-large {
            width: 58px; height: 58px; border-radius: 16px; display: grid; place-items: center;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
            color: #fff; font-family: 'Sora', sans-serif; font-size: 19px; font-weight: 700;
            box-shadow: 0 16px 30px -20px rgba(69, 103, 183, 0.95);
        }
        .peer-profile-head { display: flex; align-items: center; gap: 14px; }
        .peer-profile-head h2 { font-size: 19px; }
        .peer-profile-handle { margin-top: 2px; color: var(--muted); font-size: 12px; }
        .peer-kv { display: grid; gap: 10px; }
        .peer-kv-row { display: flex; justify-content: space-between; gap: 16px; padding-bottom: 9px; border-bottom: 1px solid #EDF1F8; font-size: 12.5px; }
        .peer-kv-row:last-child { border-bottom: 0; padding-bottom: 0; }
        .peer-kv-row dt { color: var(--muted); font-weight: 600; }
        .peer-kv-row dd { margin: 0; text-align: right; font-weight: 700; color: var(--ink); }
        .peer-soon-card { border-style: dashed; box-shadow: none; background: #FBFCFE; }
        .peer-soon-card .peer-card-body { display: flex; align-items: flex-start; gap: 12px; }
        .peer-soon-icon { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: #F1F4F9; color: #8996AC; flex-shrink: 0; }
        .peer-soon-icon svg { width: 18px; height: 18px; }

        .peer-pagination { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; margin-top: 18px; }
        .peer-pagination a, .peer-pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 34px; min-height: 34px; padding: 0 10px;
            border: 1px solid var(--line); border-radius: 8px; background: #fff;
            color: var(--ink); font-size: 12px; font-weight: 700;
        }
        .peer-pagination a:hover { background: var(--blue-soft); border-color: #C9D8F2; }
        .peer-pagination .is-current { background: var(--blue); border-color: var(--blue); color: #fff; }
        .peer-pagination .is-disabled { color: #AAB5C8; background: #F8FAFF; }
        .peer-stars { color: var(--gold); letter-spacing: 1px; font-size: 12px; }
        .peer-rating { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); font-size: 11.5px; }
        .peer-request-card { border-left: 3px solid var(--gold); }
        .peer-thread { display: grid; gap: 10px; max-height: 560px; overflow-y: auto; padding-right: 4px; }
        .peer-message { padding: 10px 12px; border-radius: 12px; background: #F8FAFF; border: 1px solid #E4EAF5; }
        .peer-message--mine { background: var(--blue-soft); border-color: #DCE6FB; }
        .peer-message-meta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 5px; color: var(--muted); font-size: 10.5px; font-weight: 700; }
        .peer-message-body { color: #33415C; font-size: 13px; line-height: 1.65; white-space: pre-line; }
        .peer-inline-form { display: flex; flex-wrap: wrap; align-items: end; gap: 8px; }
        .peer-inline-form .peer-field { min-width: 150px; flex: 1 1 150px; }
        .peer-inline-form .peer-field + .peer-field { margin-top: 0; }

        .peer-progress { height: 8px; border-radius: 999px; background: #EEF2F8; overflow: hidden; }
        .peer-progress > span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--blue-bright), var(--gold)); }
        .peer-badge-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
        .peer-badge {
            padding: 13px; border-radius: 13px; border: 1px solid var(--line); background: #FBFCFE;
            text-align: center;
        }
        .peer-badge--earned { border-color: #F3E3B4; background: #FFF9E8; }
        .peer-badge-icon {
            width: 42px; height: 42px; margin: 0 auto 8px; border-radius: 50%;
            display: grid; place-items: center; background: #F1F4F9; color: #8996AC;
            font-family: 'Sora', sans-serif; font-size: 14px; font-weight: 700;
        }
        .peer-badge--earned .peer-badge-icon { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; }
        .peer-badge-name { font-size: 11.5px; font-weight: 800; color: var(--ink); }
        .peer-badge-note { margin-top: 3px; color: var(--muted); font-size: 10px; line-height: 1.4; }
        .peer-leaderboard-row {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 9px 0; border-bottom: 1px solid #EDF1F8; font-size: 12px;
        }
        .peer-leaderboard-row:last-child { border-bottom: 0; }
        .peer-leaderboard-rank { width: 22px; color: var(--muted); font-weight: 800; font-size: 10.5px; }

        /* Quora-style public discussions */
        .q-layout { max-width: 880px; margin: 0 auto; display: flex; flex-direction: column; gap: 14px; }
        .q-composer, .q-post, .q-answer-card {
            background: #fff; border: 1px solid var(--line); border-radius: 16px;
            box-shadow: 0 24px 50px -46px rgba(9, 20, 45, 0.55);
        }
        .q-composer { padding: 16px; }
        .q-composer-head, .q-post-head { display: flex; align-items: flex-start; gap: 10px; }
        .q-avatar {
            width: 38px; height: 38px; border-radius: 50%; display: grid; place-items: center;
            flex-shrink: 0; background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
            color: #fff; font-size: 12px; font-weight: 800;
        }
        .q-post-head .q-avatar { width: 34px; height: 34px; font-size: 11px; }
        .q-composer-name { font-size: 13px; font-weight: 800; color: var(--ink); }
        .q-composer-sub, .q-post-meta { color: var(--muted); font-size: 10.5px; }
        .q-compose-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
        .q-compose-tab input { position: absolute; opacity: 0; pointer-events: none; }
        .q-compose-tab span {
            display: inline-flex; padding: 6px 11px; border-radius: 999px;
            border: 1px solid var(--line); background: #FBFCFE;
            color: var(--muted); font-size: 11px; font-weight: 800; cursor: pointer;
        }
        .q-compose-tab input:checked + span {
            background: var(--blue-soft); border-color: #C9D8F2; color: var(--blue-600);
        }
        .q-composer textarea {
            width: 100%; min-height: 78px; margin-top: 8px; padding: 8px 0;
            border: 0; background: transparent; color: var(--ink);
            font: inherit; font-size: 14px; line-height: 1.65; resize: vertical;
        }
        .q-composer textarea:focus { outline: none; }
        .q-photo-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-top: 4px; }
        .q-photo-label {
            display: inline-flex; align-items: center; gap: 6px; padding: 7px 10px;
            border-radius: 8px; border: 1px solid var(--line); background: #FBFCFE;
            color: var(--blue-600); font-size: 11.5px; font-weight: 800; cursor: pointer;
        }
        .q-photo-label:hover { background: var(--blue-soft); }
        .q-photo-input { position: absolute; opacity: 0; pointer-events: none; }
        .q-photo-name { color: var(--muted); font-size: 10.5px; }
        .q-compose-foot {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
            margin-top: 10px; padding-top: 10px; border-top: 1px solid #EEF2F8;
        }
        .q-feed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
            padding: 2px 2px 0;
        }
        .q-feed-tabs { display: flex; flex-wrap: wrap; gap: 5px; }
        .q-feed-tab {
            padding: 7px 11px; border-radius: 999px; color: var(--muted);
            font-size: 11.5px; font-weight: 800;
        }
        .q-feed-tab:hover { background: #fff; color: var(--blue-600); }
        .q-feed-tab.is-active { background: #fff; color: var(--blue-600); border: 1px solid var(--line); }
        .q-search { display: flex; gap: 6px; align-items: center; }
        .q-search input { min-height: 36px; max-width: 180px; }
        .q-post { padding: 15px 16px; }
        .q-post-author { font-size: 12.5px; color: var(--ink); line-height: 1.4; }
        .q-post-author strong { font-weight: 800; }
        .q-post-type { margin-left: auto; flex-shrink: 0; }
        .q-post-body {
            margin-top: 9px; color: #26324A; font-size: 14px; line-height: 1.72;
            overflow-wrap: anywhere;
        }
        .q-post-body--question { font-size: 16px; font-weight: 700; color: var(--ink); }
        .q-post-image {
            display: block; width: 100%; max-height: 430px; object-fit: cover;
            border-radius: 12px; margin-top: 10px; border: 1px solid var(--line);
        }
        .q-post-image[hidden] { display: none; }
        .q-action::-webkit-details-marker { display: none; }
        .q-compose-tab input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }
        .q-actions {
            display: flex; flex-wrap: wrap; align-items: center; gap: 4px;
            margin-top: 10px; padding-top: 8px; border-top: 1px solid #EEF2F8;
        }
        .q-action {
            display: inline-flex; align-items: center; gap: 5px; padding: 7px 9px;
            border-radius: 8px; border: 0; background: transparent; color: var(--muted);
            font-size: 11.5px; font-weight: 700; cursor: pointer;
        }
        .q-action:hover { background: #F5F7FB; color: var(--blue-600); }
        .q-action--agree { color: var(--success); background: var(--success-bg); }
        .q-action--disagree { color: var(--danger); background: var(--danger-bg); }
        .q-action--accept { color: #8A5A08; background: var(--warning-bg); }
        .q-answer-card { padding: 14px 16px; box-shadow: none; }
        .q-answer-card--accepted { border-color: var(--success-line); background: #FCFFFD; }
        .q-answer-body { margin-top: 8px; color: #26324A; font-size: 13.5px; line-height: 1.7; overflow-wrap: anywhere; }
        .q-answer-composer textarea { min-height: 88px; }
        .q-empty-feed { text-align: center; padding: 30px 18px; }
        @media (max-width: 700px) {
            .q-post-type { margin-left: 0; }
            .q-post-head { flex-wrap: wrap; }
            .q-post-body--question { font-size: 15px; }
            .q-search { width: 100%; }
            .q-search input { max-width: none; flex: 1; }
        }

        .peer-footer { padding: 24px 0 30px; border-top: 1px solid var(--line); background: #fff; }
        .peer-footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; color: var(--muted); font-size: 11.5px; }
        .peer-footer a { color: var(--blue-600); font-weight: 600; }
        .peer-footer a:hover { text-decoration: underline; }
        .peer-footer-motto { color: var(--gold); font-weight: 800; }

        @media (max-width: 1000px) {
            .peer-grid--sidebar { grid-template-columns: minmax(0, 1fr); }
            .peer-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .peer-subject-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .peer-menu-toggle { display: grid; }
            .peer-nav-links {
                display: none;
                flex-direction: column; align-items: stretch; gap: 2px;
                padding: 10px 0 14px;
            }
            .peer-nav-links.is-open { display: flex; }
            .peer-nav-link { padding: 11px 12px; border-bottom: 0; border-radius: 8px; }
            .peer-nav-link.is-active { background: var(--blue-soft); }
            .peer-nav-link.is-soon { padding: 11px 12px; }
        }

        @media (max-width: 700px) {
            .peer-shell { padding: 0 15px; }
            .peer-topbar-inner { min-height: 62px; gap: 9px; }
            .peer-brand-name { font-size: 16.5px; }
            .peer-module-tag { display: none; }
            .peer-user-name { display: none; }
            .peer-profile-link { display: none; }
            .peer-main { padding: 22px 0 42px; }
            .peer-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
            .peer-stat { padding: 13px; }
            .peer-stat-value { font-size: 22px; }
            .peer-grid--2, .peer-grid--3, .peer-form-grid, .peer-form-grid--3, .peer-check-grid { grid-template-columns: minmax(0, 1fr); }
            .peer-subject-grid { grid-template-columns: minmax(0, 1fr); }
            .peer-badge-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .peer-card-head, .peer-card-body, .peer-card-foot { padding-left: 15px; padding-right: 15px; }
            .peer-head-actions { width: 100%; }
            .peer-head-actions .peer-btn { flex: 1 1 auto; }
            .peer-footer-inner { flex-direction: column; align-items: flex-start; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>

    @include('components.mobile-styles')
    @stack('styles')
</head>
<body>
    <a class="peer-skip" href="#peer-main">Skip to content</a>

    <header class="peer-topbar">
        <div class="peer-shell peer-topbar-inner">
            <a href="{{ $minimal ? route('peer.landing') : ($peerProfile ? route('peer.overview') : route('peer.join')) }}" class="peer-brand" aria-label="CalMathics Peer Learning">
                <span class="peer-brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span class="peer-brand-name">Cal<span class="gold">Mathics</span></span>
                <span class="peer-module-tag">{{ $minimal ? 'Joining' : 'Peer Learning' }}</span>
            </a>

            @if(! $minimal)
                <button type="button" class="peer-menu-toggle" id="peerMenuToggle" aria-label="Toggle Peer Learning navigation" aria-expanded="false" aria-controls="peerNav">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"></path>
                    </svg>
                </button>
            @endif

            <div class="peer-user">
                @if(! $minimal)
                    @php($unreadCount = auth()->user()->unreadNotifications()->count())
                    <a href="{{ route('peer.notifications.index') }}" class="peer-notify" aria-label="Notifications{{ $unreadCount > 0 ? ', '.$unreadCount.' unread' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M13.7 21a2 2 0 0 1-3.4 0"></path></svg>
                        @if($unreadCount > 0)
                            <span class="peer-notify-count">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </a>
                @endif
                @if(auth()->user()->avatarUrl())
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ $displayName }}" class="peer-user-avatar" style="object-fit:cover;">
                @else
                    <span class="peer-user-avatar" aria-hidden="true">{{ $avatar }}</span>
                @endif
                <span class="peer-user-name">{{ $displayName }}</span>
                @if($peerProfile && ! $minimal)
                    <a href="{{ route('peer.profile') }}" class="peer-profile-link">Profile</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="peer-logout-form">
                    @csrf
                    <button type="submit" class="peer-logout">Logout</button>
                </form>
            </div>
        </div>
    </header>

    @if(! $minimal)
        <nav class="peer-navbar" aria-label="Peer Learning sections">
            <div class="peer-shell">
                <div class="peer-nav-links" id="peerNav">
                    @foreach($navItems as $item)
                        @if($item['available'])
                            <a href="{{ $item['route'] }}" class="peer-nav-link {{ $active === $item['key'] ? 'is-active' : '' }}">
                                {{ $item['label'] }}
                            </a>
                        @else
                            <span class="peer-nav-link is-soon" aria-disabled="true">
                                {{ $item['label'] }} <em>Soon</em>
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        </nav>
    @endif

    <main class="peer-main" id="peer-main">
        <div class="peer-shell">
            <div class="peer-page-head">
                <div>
                    <span class="peer-eyebrow">{{ $minimal ? 'Peer Learning onboarding' : 'CalMathics Peer Learning' }}</span>
                    <h1 class="peer-title">{{ $title }}</h1>
                    @if($description !== '')
                        <p class="peer-subtitle">{{ $description }}</p>
                    @endif
                </div>
                @if(isset($actions))
                    <div class="peer-head-actions">{{ $actions }}</div>
                @endif
            </div>

            @if(session('status'))
                <div class="peer-alert peer-alert--success" role="status">{{ session('status') }}</div>
            @endif

            @if(session('info'))
                <div class="peer-alert peer-alert--info" role="status">{{ session('info') }}</div>
            @endif

            @if(session('error'))
                <div class="peer-alert peer-alert--danger" role="alert">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="peer-alert peer-alert--danger" role="alert">
                    <strong>Please check the form.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    <footer class="peer-footer" style="padding:16px 0;">
        <div class="peer-shell peer-footer-inner">
            <span>&copy; {{ date('Y') }} <strong style="color:var(--ink);">CalMathics</strong> Peer Learning &middot; <span class="peer-footer-motto">Learn Together. Lift Others.</span></span>
            <span>
                <a href="{{ route('peer.guidelines') }}">Safety</a>
                &middot; <a href="{{ url('/') }}">CalMathics</a>
                &middot; <a href="{{ route('legal.privacy') }}">Privacy</a>
            </span>
        </div>
    </footer>

    <script>
        (function () {
            var toggle = document.getElementById('peerMenuToggle');
            var nav = document.getElementById('peerNav');

            if (toggle && nav) {
                toggle.addEventListener('click', function () {
                    var open = nav.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
