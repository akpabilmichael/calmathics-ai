<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#060D20">
    <meta name="description" content="Play Calculator Detective and Chief Examiner, CalMathics learning games for the 991ES Plus scientific calculator.">

    <title>Calculator Detective | CalMathics Games</title>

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

    <script
        src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"
        async>
    </script>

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
            --success: #1B7F5A;
            --success-bg: #EAF8F1;
            --success-line: #B9E4CF;
            --danger: #B4372A;
            --danger-bg: #FFF4F1;
            --danger-line: #F3C9C2;
            --shadow: 0 24px 50px -30px rgba(9, 20, 45, 0.35);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--surface);
            color: var(--ink);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.025em; }
        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        ::selection { background: rgba(69, 103, 183, 0.2); }

        .game-page { min-height: 100vh; display: flex; flex-direction: column; }

        /* TOP BAR */
        .top-bar {
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(6, 13, 32, 0.94);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .top-bar-inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .brand-row { display: flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue-600));
            box-shadow: 0 10px 22px -10px rgba(69, 103, 183, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
            flex-shrink: 0;
        }
        .brand { font-family: 'Sora', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.02em; line-height: 1.1; }
        .brand-cal { color: #fff; }
        .brand-mathics { color: var(--gold-bright); }
        .games-label {
            display: block;
            margin-top: 2px;
            color: #8FA0C2;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .user-area { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .user-area form { margin: 0; }
        .user-name { color: #DCE5F7; font-size: 12.5px; font-weight: 600; }
        .profile-link,
        .logout-button {
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 8px;
            padding: 7px 12px;
            transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        .profile-link { color: #DCE5F7; border: 1px solid rgba(255, 255, 255, 0.18); background: transparent; }
        .profile-link:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.3); }
        .logout-button { border: 1px solid rgba(255, 255, 255, 0.18); background: transparent; color: #C3CEE5; cursor: pointer; }
        .logout-button:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            color: #fff;
            padding: 34px 0 38px;
            background:
                radial-gradient(760px 380px at 82% 0%, rgba(69, 103, 183, 0.42), transparent 62%),
                radial-gradient(520px 320px at 4% 100%, rgba(212, 167, 44, 0.14), transparent 62%),
                linear-gradient(180deg, #060D20 0%, #0A1530 68%, #0B1735 100%);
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
            -webkit-mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
            mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
        }
        .hero-inner {
            position: relative;
            z-index: 1;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .detective-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 28px;
            flex-shrink: 0;
            background: linear-gradient(145deg, #F5D274, var(--gold));
            box-shadow: 0 16px 30px -16px rgba(212, 167, 44, 0.9);
        }
        .hero h1 { font-size: clamp(27px, 3.4vw, 36px); font-weight: 700; letter-spacing: -0.035em; }
        .hero p { margin-top: 5px; max-width: 620px; color: #A9B6D2; font-size: 14.5px; }

        /* CONTENT */
        .content { width: 100%; max-width: 1080px; margin: 28px auto 56px; padding: 0 24px; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: var(--shadow); }

        /* SETUP */
        .setup-card { padding: 24px; }
        .section-title { font-size: 20px; }
        .section-description { margin: 6px 0 20px; color: var(--muted); font-size: 13.5px; max-width: 780px; }
        .setup-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .field select {
            width: 100%;
            min-height: 46px;
            padding: 0 12px;
            border: 1px solid #CFD8E8;
            border-radius: 10px;
            background: #FBFCFE;
            color: var(--ink);
            font-size: 14.5px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .field select:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }

        .start-button {
            width: 100%;
            margin-top: 18px;
            min-height: 50px;
            border: 0;
            border-radius: 11px;
            cursor: pointer;
            background: linear-gradient(135deg, #F5D274, var(--gold));
            color: #231A05;
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: 0.02em;
            box-shadow: 0 16px 34px -16px rgba(212, 167, 44, 0.85);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }
        .start-button:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 22px 40px -16px rgba(212, 167, 44, 0.95); }
        .start-button:disabled { opacity: 0.6; cursor: not-allowed; }

        /* GENERATION PROGRESS */
        .generation-progress {
            display: none;
            margin-top: 18px;
            padding: 16px;
            background: #F8FAFF;
            border: 1px solid var(--line);
            border-radius: 12px;
        }
        .progress-header { display: flex; justify-content: space-between; gap: 10px; font-size: 12.5px; font-weight: 700; color: var(--blue-600); margin-bottom: 9px; }
        .progress-bar-outer { height: 9px; background: #E5EDF5; border-radius: 999px; overflow: hidden; }
        .progress-bar-inner { height: 100%; width: 0; background: linear-gradient(90deg, var(--gold), var(--gold-bright)); transition: width 0.4s ease; }
        .progress-detail { margin-top: 8px; font-size: 12px; color: var(--muted); }

        /* GAME */
        .game-card { display: none; overflow: hidden; }
        .game-top {
            background: linear-gradient(135deg, var(--blue), var(--blue-600));
            color: #fff;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }
        .game-top-item { font-size: 11.5px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: #D7E1F5; }
        .game-top-item strong { display: block; margin-top: 2px; color: #fff; font-size: 18px; font-family: 'Sora', sans-serif; letter-spacing: -0.01em; }
        .quit-link {
            margin-left: auto; align-self: center; flex-shrink: 0;
            padding: 8px 13px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.32);
            color: #fff; font-size: 12px; font-weight: 700; cursor: pointer;
            transition: background 0.2s ease;
        }
        .quit-link:hover { background: rgba(255, 255, 255, 0.14); }
        .game-body { padding: 24px; }
        .progress-wrap { margin-bottom: 20px; }
        .progress-label { display: flex; justify-content: space-between; gap: 10px; margin-bottom: 7px; font-size: 12px; font-weight: 600; color: var(--muted); }
        .progress-bar { height: 8px; background: #E5EDF5; border-radius: 20px; overflow: hidden; }
        .progress-fill { height: 100%; width: 0; background: linear-gradient(90deg, var(--gold), var(--gold-bright)); transition: width 0.3s ease; }

        .question-box {
            background: var(--blue-soft);
            border: 1px solid #DCE6FB;
            border-left: 4px solid var(--gold);
            padding: 18px 20px;
            border-radius: 12px;
            margin-bottom: 18px;
        }
        .question-box h2 { font-size: 11.5px; color: var(--blue-600); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; }
        .question-text { font-size: 17px; line-height: 1.65; }

        .button-sequence {
            display: none;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-top: 14px;
            padding: 10px 12px;
            border: 1px solid #D5E0F7;
            border-radius: 12px;
            background: #fff;
        }
        .button-sequence.is-visible { display: flex; }
        .button-sequence-label {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #5A6A8C;
            margin-right: 3px;
        }
        .button-sequence .key-button { width: 42px; height: 42px; object-fit: contain; }
        .button-sequence-arrow { color: #92A3C4; font-size: 14px; }
        .inline-key {
            display: inline-block;
            height: 34px;
            width: auto;
            max-width: 74px;
            object-fit: contain;
            vertical-align: middle;
            margin: 0 2px;
        }
        .option-button .inline-key { height: 32px; }
        .feedback-answer { margin-bottom: 8px; font-weight: 700; color: #7A2418; }
        .feedback-answer .inline-key { height: 32px; }
        .feedback.correct .feedback-answer { color: #14624A; }

        .options { display: grid; gap: 10px; }
        .option-button {
            width: 100%;
            text-align: left;
            padding: 14px 16px;
            border: 1px solid #CFD8E8;
            border-radius: 11px;
            background: #fff;
            color: var(--ink);
            font-size: 14.5px;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
        }
        .option-button:hover:not(:disabled) { border-color: var(--blue); background: #F4F8FF; transform: translateY(-1px); }
        .option-button:disabled { cursor: default; }
        .option-button.correct { border-color: var(--success-line); background: var(--success-bg); color: var(--success); }
        .option-button.wrong { border-color: var(--danger-line); background: var(--danger-bg); color: var(--danger); }

        .feedback { display: none; margin-top: 18px; padding: 16px; border-radius: 12px; line-height: 1.65; font-size: 14px; }
        .feedback.correct { display: block; background: var(--success-bg); border: 1px solid var(--success-line); color: #14624A; }
        .feedback.wrong { display: block; background: var(--danger-bg); border: 1px solid var(--danger-line); color: #8A2C1D; }
        .feedback-title { font-weight: 800; margin-bottom: 5px; }
        #feedbackExplanation { line-height: 1.55; }
        #feedbackExplanation mjx-container[display="true"] { margin: 0.15em 0 !important; }
        #feedbackExplanation mjx-container:first-child { margin-top: 0 !important; }
        #feedbackExplanation mjx-container:last-child { margin-bottom: 0 !important; }

        .next-button {
            display: none;
            margin-top: 18px;
            padding: 12px 22px;
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 14px 28px -16px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .next-button:hover { transform: translateY(-1px); }

        /* COMPLETE */
        .complete-card { display: none; text-align: center; padding: 40px 24px; }
        .complete-icon { font-size: 46px; margin-bottom: 8px; }
        .complete-card h2 { font-size: 24px; }
        .complete-card p { margin-top: 6px; color: var(--muted); font-size: 14px; }
        .final-score { font-family: 'Sora', sans-serif; font-size: 44px; font-weight: 700; letter-spacing: -0.03em; color: var(--gold); margin: 14px 0 4px; }
        .replay-button,
        .share-button,
        .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .replay-button { border: 0; background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 14px 28px -16px rgba(69, 103, 183, 0.95); }
        .share-button { border: 0; background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; box-shadow: 0 14px 28px -16px rgba(212, 167, 44, 0.9); }
        .secondary-button { border: 1px solid #C9D3E6; background: #fff; color: var(--blue-600); }
        .replay-button:hover,
        .share-button:hover,
        .secondary-button:hover { transform: translateY(-1px); }
        .replay-button:disabled,
        .share-button:disabled,
        .secondary-button:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .share-status { display: none; margin-top: 12px; font-size: 12.5px; color: var(--muted); }

        /* LOADING + ERRORS */
        .loading { display: none; margin-top: 15px; text-align: center; color: var(--blue-600); font-size: 13.5px; font-weight: 600; }
        .error-message { display: none; margin-top: 15px; padding: 12px 14px; border-radius: 10px; background: var(--danger-bg); border: 1px solid var(--danger-line); color: #8A2C1D; font-size: 13.5px; }

        /* RESPONSIVE */
        @media (max-width: 820px) {
            .setup-grid { grid-template-columns: 1fr; }
            .top-bar-inner { padding: 12px 16px; min-height: 64px; gap: 12px; }
            .user-name { display: none; }
        }
        @media (max-width: 620px) {
            .dashboard-link { display: none; }
            .top-bar-inner { min-height: 58px; padding: 10px 14px; }
            .game-top { padding: 12px 16px; gap: 10px; }
            .game-top-item strong { font-size: 16px; }
            .hero { padding: 26px 0 30px; }
            .hero-inner { padding: 0 16px; gap: 14px; }
            .detective-icon { width: 48px; height: 48px; font-size: 23px; border-radius: 13px; }
            .content { margin: 20px auto 40px; padding: 0 16px; }
            .setup-card { padding: 18px; }
            .game-body { padding: 16px; }
            .question-text { font-size: 15.5px; }
            .option-button { font-size: 14px; padding: 13px 14px; }
            .final-score { font-size: 38px; }
            .replay-button,
            .share-button,
            .secondary-button { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
        }

    </style>
    @include('components.mobile-styles')
</head>

<body>

<div class="game-page">

    <!-- CalMathics Brand + User Account -->
    <div class="top-bar">
        <div class="top-bar-inner">

            <a href="{{ route('games.index') }}" class="brand-row" aria-label="CalMathics Games">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                        <path d="M8 6.5h8"></path>
                        <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                    </svg>
                </span>
                <span>
                    <span class="brand"><span class="brand-cal">Cal</span><span class="brand-mathics">Mathics</span></span>
                    <span class="games-label">Learning Games</span>
                </span>
            </a>

            <div class="user-area">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <a href="{{ url('/') }}" class="profile-link">Home</a>
                <a href="{{ route('profile') }}" class="profile-link">Profile</a>
                <a href="{{ route('dashboard') }}" class="profile-link dashboard-link">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </div>

        </div>
    </div>

    <!-- Game Hero -->
    <section class="hero">

        <div class="hero-inner">

            <div class="detective-icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#231A05" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10.5" cy="10.5" r="6.5"></circle>
                    <path d="M20 20l-4.6-4.6"></path>
                </svg>
            </div>

            <div>

                <h1>
                    Calculator Detective
                </h1>

                <p>
                    Find the mistake. Prove the correct calculator procedure.
                </p>

            </div>

        </div>

    </section>

    <main class="content">

        <!-- Setup -->
        <section
            id="setupCard"
            class="card setup-card">

            <h2 class="section-title">
                Start Your Investigation
            </h2>

            <p class="section-description">
                Choose your subject, class level and difficulty.
                CalMathics AI will prepare a 10-question investigation for you.
            </p>

            <div class="setup-grid">

                <div class="field">

                    <label for="subject">
                        Subject
                    </label>

                    <select id="subject">

                        <option value="core_mathematics">
                            Core Mathematics
                        </option>

                        <option value="further_mathematics">
                            Further Mathematics
                        </option>

                    </select>

                </div>

                <div class="field">

                    <label for="classLevel">
                        Class Level
                    </label>

                    <select id="classLevel">

                        <option value="pre_shs">
                            Pre-SHS
                        </option>

                        <option value="basic_10">
                            Basic 10
                        </option>

                        <option value="basic_11">
                            Basic 11
                        </option>

                        <option value="basic_12">
                            Basic 12
                        </option>

                        <option value="wassce_mode">
                            WASSCE Mode
                        </option>

                    </select>

                </div>

                <div class="field">

                    <label for="difficulty">
                        Difficulty
                    </label>

                    <select id="difficulty">

                        <option value="easy">
                            Beginner
                        </option>

                        <option value="medium">
                            Master
                        </option>

                        <option value="hard">
                            Grandmaster
                        </option>

                    </select>

                </div>

            </div>

            <button
                type="button"
                id="startButton"
                class="start-button">

                🔎 START GAME

            </button>

            <div
                id="generationProgress"
                class="generation-progress">

                <div class="progress-header">

                    <span id="progressStatus">
                        Preparing your investigation...
                    </span>

                    <span id="progressPercentText">
                        0%
                    </span>

                </div>

                <div class="progress-bar-outer">

                    <div
                        id="progressBarFill"
                        class="progress-bar-inner">
                    </div>

                </div>

                <div
                    id="progressDetail"
                    class="progress-detail">

                    Starting up...

                </div>

            </div>

            <div
                id="loadingMessage"
                class="loading">

                CalMathics AI is preparing your investigation...

            </div>

            <div
                id="errorMessage"
                class="error-message">
            </div>

        </section>

        <!-- Game -->
        <section
            id="gameCard"
            class="card game-card">

            <div class="game-top">

                <div class="game-top-item">

                    Question

                    <strong>
                        <span id="questionNumber">1</span>/10
                    </strong>

                </div>

                <div class="game-top-item">

                    Score

                    <strong>
                        <span id="score">0</span>
                    </strong>

                </div>

                <div class="game-top-item">

                    Difficulty

                    <strong id="gameDifficulty">
                        Beginner
                    </strong>

                </div>

                <a href="{{ route('games.index') }}" class="quit-link">
                    Quit game
                </a>

            </div>

            <div class="game-body">

                <div class="progress-wrap">

                    <div class="progress-label">

                        <span>
                            Investigation progress
                        </span>

                        <span id="progressText">
                            0%
                        </span>

                    </div>

                    <div class="progress-bar">

                        <div
                            id="progressFill"
                            class="progress-fill">
                        </div>

                    </div>

                </div>

                <div class="question-box">

                    <h2>
                        Case File
                    </h2>

                    <div
                        id="questionText"
                        class="question-text">
                    </div>

                    <div
                        id="questionButtons"
                        class="button-sequence"
                        aria-label="Calculator keys for this question">
                    </div>

                </div>

                <div
                    id="options"
                    class="options">
                </div>

                <div
                    id="feedback"
                    class="feedback">

                    <div
                        id="feedbackTitle"
                        class="feedback-title">
                    </div>

                    <div
                        id="feedbackAnswer"
                        class="feedback-answer">
                    </div>

                    <div
                        id="feedbackExplanation">
                    </div>

                </div>

                <button
                    type="button"
                    id="nextButton"
                    class="next-button">

                    Next Investigation →

                </button>

            </div>

        </section>

        <!-- Complete -->
        <section
            id="completeCard"
            class="card complete-card">

            <div class="complete-icon">
                🏆
            </div>

            <h2>
                Investigation Complete!
            </h2>

            <p>
                You have completed all 10 cases.
            </p>

            <div
                id="finalScore"
                class="final-score">

                0/10

            </div>

            <button
                type="button"
                id="replayButton"
                class="replay-button">

                🔄 Investigate Again

            </button>

            <button
                type="button"
                id="shareButton"
                class="share-button">

                📣 Challenge a Friend

            </button>

            <button
                type="button"
                id="copyChallengeLinkButton"
                class="secondary-button">

                🔗 Copy Challenge Link

            </button>

            <a
                href="{{ route('games.index') }}"
                class="secondary-button">

                Change game

            </a>

            <div
                id="shareStatus"
                class="share-status">
            </div>

        </section>

    </main>

</div>

<script>

    const startButton =
        document.getElementById('startButton');

    const replayButton =
        document.getElementById('replayButton');

    const shareButton =
        document.getElementById('shareButton');

    const copyChallengeLinkButton =
        document.getElementById(
            'copyChallengeLinkButton'
        );

    const shareStatus =
        document.getElementById('shareStatus');

    const setupCard =
        document.getElementById('setupCard');

    const gameCard =
        document.getElementById('gameCard');

    const completeCard =
        document.getElementById('completeCard');

    const loadingMessage =
        document.getElementById('loadingMessage');

    const errorMessage =
        document.getElementById('errorMessage');

    const subjectSelect =
        document.getElementById('subject');

    const classLevelSelect =
        document.getElementById('classLevel');

    const difficultySelect =
        document.getElementById('difficulty');

    const questionNumber =
        document.getElementById('questionNumber');

    const scoreElement =
        document.getElementById('score');

    const gameDifficulty =
        document.getElementById('gameDifficulty');

    const progressText =
        document.getElementById('progressText');

    const progressFill =
        document.getElementById('progressFill');

    const questionText =
        document.getElementById('questionText');

    const questionButtons =
        document.getElementById('questionButtons');

    const calculatorButtons =
        @json(\App\Support\CalculatorButtons::all());

    /* Warm the browser cache so key images render with the question. */
    Object.values(calculatorButtons).forEach((src) => {
        const preload = new Image();
        preload.src = src;
    });

    const optionsContainer =
        document.getElementById('options');

    const feedback =
        document.getElementById('feedback');

    const feedbackTitle =
        document.getElementById('feedbackTitle');

    const feedbackAnswer =
        document.getElementById('feedbackAnswer');

    const feedbackExplanation =
        document.getElementById(
            'feedbackExplanation'
        );

    const nextButton =
        document.getElementById('nextButton');

    const finalScore =
        document.getElementById('finalScore');

    const generationProgress =
        document.getElementById('generationProgress');

    const progressStatusEl =
        document.getElementById('progressStatus');

    const progressPercentText =
        document.getElementById(
            'progressPercentText'
        );

    const progressBarFill =
        document.getElementById('progressBarFill');

    const progressDetail =
        document.getElementById('progressDetail');


    let currentQuestion = 0;

    let score = 0;

    let sessionId = null;

    let answered = false;

    /*
    |--------------------------------------------------------------------------
    | CHALLENGE URL
    |--------------------------------------------------------------------------
    |
    | A challenge is created only once.
    |
    | Both "Challenge a Friend" and "Copy Challenge Link"
    | use the same challenge URL.
    |
    */

    let challengeUrl = null;

    let pollInterval = null;

    let simInterval = null;

    let generationPercent = 0;


    const difficultyNames = {

        easy: 'Beginner',

        medium: 'Master',

        hard: 'Grandmaster'

    };


    /*
    |--------------------------------------------------------------------------
    | ACCEPT CHALLENGE SETTINGS
    |--------------------------------------------------------------------------
    |
    | If Calculator Detective was opened from a challenge,
    | automatically select the challenge creator's
    | Subject, Class and Difficulty.
    |
    */

    function loadChallengeSettings() {

        const params =
            new URLSearchParams(
                window.location.search
            );

        const challengeSubject =
            params.get('subject');

        const challengeClass =
            params.get('class_level');

        const challengeDifficulty =
            params.get('difficulty');

        if (
            !challengeSubject ||
            !challengeClass ||
            !challengeDifficulty
        ) {
            return;
        }

        const validSubjects = [

            'core_mathematics',

            'further_mathematics'

        ];

        const validClasses = [

            'pre_shs',

            'basic_10',

            'basic_11',

            'basic_12',

            'wassce_mode'

        ];

        const validDifficulties = [

            'easy',

            'medium',

            'hard'

        ];

        if (
            !validSubjects.includes(
                challengeSubject
            ) ||

            !validClasses.includes(
                challengeClass
            ) ||

            !validDifficulties.includes(
                challengeDifficulty
            )
        ) {
            return;
        }

        subjectSelect.value =
            challengeSubject;

        classLevelSelect.value =
            challengeClass;

        difficultySelect.value =
            challengeDifficulty;
    }


    function showError(message) {

        errorMessage.textContent =
            message;

        errorMessage.style.display =
            'block';
    }


    function friendlyError(error, fallback) {

        const message =
            (error && error.message
                ? error.message
                : ''
            ).trim();

        if (/failed to fetch|networkerror|network request failed|load failed|err_internet|err_network/i.test(message)) {
            return 'We could not reach CalMathics. Please check your internet connection and try again.';
        }

        if (/timeout|timed out|aborted/i.test(message)) {
            return 'The connection is taking too long. Please check your internet connection and try again.';
        }

        if (/server error|internal server|\b5\d\d\b|openai|json|unexpected token/i.test(message)) {
            return 'Something went wrong while preparing your game. Please try again in a moment.';
        }

        return message || fallback;
    }


    function hideError() {

        errorMessage.style.display =
            'none';

        errorMessage.textContent =
            '';
    }


    function typesetMath(retries) {

        retries = retries || 0;

        if (! window.MathJax) {
            return;
        }

        if (
            window.MathJax.startup &&
            window.MathJax.startup.promise
        ) {

            window.MathJax.startup.promise.then(function () {

                MathJax.typesetClear([

                    questionText,

                    optionsContainer,

                    feedbackExplanation,

                    feedbackAnswer

                ]);

                MathJax.typesetPromise([

                    questionText,

                    optionsContainer,

                    feedbackExplanation,

                    feedbackAnswer

                ]).catch((error) => {

                    console.error(
                        'MathJax rendering error:',
                        error
                    );

                });

            }).catch(function () {});

            return;
        }

        if (retries < 40) {

            setTimeout(
                function () { typesetMath(retries + 1); },
                150
            );
        }
    }


    function updateProgress() {

        const percentage =
            Math.round(
                (currentQuestion / 10) * 100
            );

        progressText.textContent =
            percentage + '%';

        progressFill.style.width =
            percentage + '%';
    }


    function updateGenProgress(percent, message, detail) {

        const safePercent =
            Math.max(
                0,
                Math.min(100, percent)
            );

        /*
        |----------------------------------------------------------------------
        | MONOTONIC READING
        |----------------------------------------------------------------------
        |
        | The percentage must never move backwards while questions are
        | being created, so the highest value seen is the one shown.
        |
        */

        if (safePercent > generationPercent) {

            generationPercent =
                safePercent;
        }

        progressBarFill.style.width =
            generationPercent + '%';

        progressPercentText.textContent =
            generationPercent + '%';

        if (message) {

            progressStatusEl.textContent =
                message;
        }

        if (detail) {

            progressDetail.textContent =
                detail;
        }
    }


    function stopGenerationTracking() {

        if (pollInterval) {

            clearInterval(pollInterval);

            pollInterval = null;
        }

        if (simInterval) {

            clearInterval(simInterval);

            simInterval = null;
        }
    }


    function startGenerationTracking() {

        stopGenerationTracking();

        let simulated = 0;

        /*
        |----------------------------------------------------------------------
        | CREEPING PROGRESS
        |----------------------------------------------------------------------
        |
        | Gives an immediate reading while the AI request is in flight.
        | The real percentage from the server takes over on each poll.
        |
        */

        simInterval =
            setInterval(function () {

                simulated += 5;

                if (simulated > 85) {

                    simulated = 85;
                }

                updateGenProgress(
                    simulated,
                    null,
                    'Generating investigation questions...'
                );

            }, 800);

        pollInterval =
            setInterval(async function () {

                try {

                    const response =
                        await fetch(
                            "{{ route('games.calculator-detective.generate.status') }}",
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json',

                                    'Accept': 'application/json',

                                    'X-CSRF-TOKEN':
                                        document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            ?.getAttribute(
                                                'content'
                                            ) || ''
                                }
                            }
                        );

                    const data =
                        await response.json();

                    /*
                    |------------------------------------------------------------------
                    | IGNORE IDLE
                    |------------------------------------------------------------------
                    |
                    | The session key is only written once the start request
                    | finishes, so early polls report "idle". Those readings
                    | are ignored and the simulated progress carries on.
                    |
                    */

                    if (data.status === 'idle') {

                        return;
                    }

                    if (typeof data.percent === 'number') {

                        updateGenProgress(
                            data.percent,
                            data.message,
                            data.status === 'done'
                                ? 'Almost ready...'
                                : 'This may take a moment...'
                        );
                    }

                    if (data.status === 'error') {

                        stopGenerationTracking();

                        showError(
                            data.message ||
                            'Failed to generate questions.'
                        );

                        startButton.disabled =
                            false;

                        generationProgress.style.display =
                            'none';
                    }

                } catch (error) {

                    /*
                    | Ignore polling errors. The main request still
                    | decides whether the game can start.
                    */

                }

            }, 500);
    }


    /*
    |--------------------------------------------------------------------------
    | REAL CALCULATOR KEYS
    |--------------------------------------------------------------------------
    |
    | When a question is about entering an expression into the 991ES Plus,
    | show the actual key images instead of describing the keys in text.
    |
    */

    function renderKeyTokens(text) {

        if (text === null || text === undefined) {
            return '';
        }

        return String(text).replace(
            /\[\[([a-zA-Z0-9_+\-]+)\]\]/g,
            (match, name) => {

                const src = calculatorButtons[name];

                if (!src) {
                    return name.replace(/_/g, ' ');
                }

                return '<img class="inline-key" src="' +
                    src +
                    '" alt="' +
                    name.replace(/_/g, ' ') +
                    ' key" loading="eager" decoding="async">';

            }
        );
    }

    function toMath(text) {

        if (text === null || text === undefined) {
            return '';
        }

        let value = String(text);

        value = value.replace(
            /(\d+)\s*\/\s*(\d+)/g,
            '\\(\\dfrac{$1}{$2}\\)'
        );

        value = value.replace(
            /([0-9a-zA-Z])\^(\d+)/g,
            '\\($1^{$2}\\)'
        );

        value = value.replace(/\\frac/g, '\\dfrac');

        return value;
    }

    function toResultMath(text) {

        if (text === null || text === undefined) {
            return '';
        }

        let result = toMath(text);

        result = result.replace(
            /\\\((.*?)\\\)/gs,
            function (match, math) {
                if (/[=\\]/.test(math)) {
                    return '\\[' + math + '\\]';
                }

                return match;
            }
        );

        return result;
    }


    function renderButtonSequence(sequence) {

        questionButtons.innerHTML = '';

        if (!Array.isArray(sequence) || sequence.length === 0) {

            questionButtons.classList.remove('is-visible');

            return;
        }

        const keys = sequence
            .map(name => calculatorButtons[name])
            .filter(Boolean);

        if (keys.length === 0) {

            questionButtons.classList.remove('is-visible');

            return;
        }

        const label =
            document.createElement('span');

        label.className =
            'button-sequence-label';

        label.textContent =
            'Keys to press';

        questionButtons.appendChild(label);

        keys.forEach((src, index) => {

            if (index > 0) {

                const arrow =
                    document.createElement('span');

                arrow.className =
                    'button-sequence-arrow';

                arrow.textContent =
                    '→';

                questionButtons.appendChild(arrow);
            }

            const image =
                document.createElement('img');

            image.src =
                src;

            image.alt =
                'Calculator key';

            image.className =
                'key-button';

            image.loading =
                'eager';

            image.decoding =
                'async';

            questionButtons.appendChild(image);

        });

        questionButtons.classList.add('is-visible');
    }


    function renderQuestion(question) {

        answered = false;

        questionNumber.textContent =
            currentQuestion;

        scoreElement.textContent =
            score;

        questionText.innerHTML =
            renderKeyTokens(
                toMath(
                    question.question || ''
                )
            );

        const options =
            question.options || {};

        const hasSequenceOptions =
            Object.values(options).some(
                value => /\[\[[^\]]+\]\]/.test(
                    String(value)
                )
            );

        renderButtonSequence(
            hasSequenceOptions
                ? []
                : question.button_sequence
        );

        optionsContainer.innerHTML =
            '';

        Object.entries(options).forEach(
            ([key, value]) => {

                const button =
                    document.createElement(
                        'button'
                    );

                button.type =
                    'button';

                button.className =
                    'option-button';

                button.dataset.answer =
                    key;

                button.innerHTML = `
                    <strong>${key}.</strong>
                    ${renderKeyTokens(toMath(value))}
                `;

                button.addEventListener(
                    'click',
                    () => {

                        submitAnswer(
                            key,
                            button
                        );

                    }
                );

                optionsContainer.appendChild(
                    button
                );

            }
        );

        feedback.className =
            'feedback';

        feedbackTitle.textContent =
            '';

        feedbackAnswer.innerHTML =
            '';

        feedbackExplanation.innerHTML =
            '';

        nextButton.style.display =
            'none';

        updateProgress();

        typesetMath();
    }


    async function startGame() {

        hideError();

        startButton.disabled =
            true;

        loadingMessage.style.display =
            'none';

        generationPercent =
            0;

        generationProgress.style.display =
            'block';

        updateGenProgress(
            0,
            'Preparing your investigation...',
            'Starting up...'
        );

        startGenerationTracking();

        try {

            const response =
                await fetch(
                    "{{ route('games.calculator-detective.start') }}",
                    {
                        method: 'POST',

                        headers: {

                            'Content-Type':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    ?.getAttribute(
                                        'content'
                                    ) || ''

                        },

                        body: JSON.stringify({

                            subject:
                                subjectSelect.value,

                            class_level:
                                classLevelSelect.value,

                            difficulty:
                                difficultySelect.value

                        })
                    }
                );

            const data =
                await response.json();

            if (!response.ok) {

                throw new Error(

                    data.error ||

                    'Unable to start the investigation.'

                );
            }

            sessionId =
                data.session_id;

            currentQuestion =
                1;

            score =
                0;

            stopGenerationTracking();

            updateGenProgress(
                100,
                'Investigation ready!',
                'Loading session...'
            );

            setupCard.style.display =
                'none';

            completeCard.style.display =
                'none';

            generationProgress.style.display =
                'none';

            gameCard.style.display =
                'block';

            gameDifficulty.textContent =
                difficultyNames[
                    difficultySelect.value
                ];

            renderQuestion(data);

        } catch (error) {

            stopGenerationTracking();

            generationProgress.style.display =
                'none';

            showError(

                friendlyError(
                    error,
                    'We could not start the game. Please check your connection and try again.'
                )

            );

        } finally {

            startButton.disabled =
                false;

            loadingMessage.style.display =
                'none';
        }
    }


    async function submitAnswer(
        answer,
        selectedButton
    ) {

        if (answered) {
            return;
        }

        answered =
            true;

        const optionButtons =
            optionsContainer.querySelectorAll(
                '.option-button'
            );

        optionButtons.forEach(
            button => {

                button.disabled =
                    true;

            }
        );

        try {

            const response =
                await fetch(
                    "{{ route('games.calculator-detective.answer') }}",
                    {
                        method: 'POST',

                        headers: {

                            'Content-Type':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    ?.getAttribute(
                                        'content'
                                    ) || ''

                        },

                        body: JSON.stringify({

                            session_id:
                                sessionId,

                            answer:
                                answer

                        })
                    }
                );

            const data =
                await response.json();

            if (!response.ok) {

                throw new Error(

                    data.error ||

                    'Unable to submit your answer.'

                );
            }

            if (data.correct) {

                score++;

                selectedButton.classList.add(
                    'correct'
                );

                feedback.className =
                    'feedback correct';

                feedbackTitle.textContent =
                    '✓ Correct! Good detective work.';

                feedbackAnswer.innerHTML =
                    '';

            } else {

                selectedButton.classList.add(
                    'wrong'
                );

                feedback.className =
                    'feedback wrong';

                feedbackTitle.textContent =
                    '✗ Not quite. Check the procedure.';

                feedbackAnswer.innerHTML =
                    'Correct answer: ' +
                    renderKeyTokens(
                        toResultMath(data.correct_answer || '')
                    );

            }

            scoreElement.textContent =
                score;

            feedbackExplanation.innerHTML =
                toResultMath(data.explanation || '');

            feedback.style.display =
                'block';

            typesetMath();

            if (currentQuestion < 10) {

                nextButton.textContent =
                    'Next question';

                nextButton.style.display =
                    'inline-block';

            } else {

                /*
                |------------------------------------------------------------------
                | FINAL QUESTION
                |------------------------------------------------------------------
                |
                | Keep the answer and explanation on screen. The student decides
                | when to reveal the final score.
                |
                */

                nextButton.textContent =
                    'See my final score';

                nextButton.style.display =
                    'inline-block';

            }

        } catch (error) {

            answered =
                false;

            optionButtons.forEach(
                button => {

                    button.disabled =
                        false;

                }
            );

            showError(

                friendlyError(
                    error,
                    'We could not mark your answer. Please check your connection and try again.'
                )

            );
        }
    }


    async function nextQuestion() {

        if (currentQuestion >= 10) {

            completeGame();

            return;
        }

        nextButton.disabled =
            true;

        try {

            const response =
                await fetch(
                    "{{ route('games.calculator-detective.next') }}",
                    {
                        method: 'POST',

                        headers: {

                            'Content-Type':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    ?.getAttribute(
                                        'content'
                                    ) || ''

                        },

                        body: JSON.stringify({

                            session_id:
                                sessionId

                        })
                    }
                );

            const data =
                await response.json();

            if (!response.ok) {

                throw new Error(

                    data.error ||

                    'Unable to load the next question.'

                );
            }

            currentQuestion++;

            renderQuestion(data);

        } catch (error) {

            showError(

                friendlyError(
                    error,
                    'We could not load the next question. Please check your connection and try again.'
                )

            );

        } finally {

            nextButton.disabled =
                false;
        }
    }


    function completeGame() {

        gameCard.style.display =
            'none';

        completeCard.style.display =
            'block';

        finalScore.textContent =
            score + '/10';

        shareStatus.style.display =
            'none';

        shareStatus.textContent =
            '';

        /*
        |--------------------------------------------------------------------------
        | RESET PREVIOUS CHALLENGE
        |--------------------------------------------------------------------------
        |
        | A new completed game should create a new challenge.
        |
        */

        challengeUrl =
            null;
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE CHALLENGE
    |--------------------------------------------------------------------------
    */

    async function createChallenge() {

        /*
        | If a challenge already exists for this completed game,
        | reuse it.
        */

        if (challengeUrl) {

            return challengeUrl;
        }

        const response =
            await fetch(
                '{{ route('games.challenge.store') }}',
                {
                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'Accept':
                            'application/json',

                        'X-CSRF-TOKEN':
                            document
                                .querySelector(
                                    'meta[name="csrf-token"]'
                                )
                                .getAttribute(
                                    'content'
                                )

                    },

                    body: JSON.stringify({

                        game_name:
                            'Calculator Detective',

                        subject:
                            subjectSelect.value,

                        class_level:
                            classLevelSelect.value,

                        score:
                            score,

                        total_questions:
                            10,

                        difficulty:
                            difficultySelect.value

                    })
                }
            );

        const responseText =
            await response.text();

        let payload = null;

        try {

            payload =
                JSON.parse(
                    responseText
                );

        } catch (parseError) {

            payload = null;

        }

        if (!response.ok) {

            const message =
                payload && (payload.message || payload.error)
                    ? (payload.message || payload.error)
                    : 'We could not create the challenge. Please check your connection and try again.';

            throw new Error(message);
        }

        if (!payload || !payload.url) {

            throw new Error(
                'We could not create the challenge link. Please try again.'
            );
        }

        challengeUrl =
            payload.url;

        return challengeUrl;
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE SHARE MESSAGE
    |--------------------------------------------------------------------------
    */

    function getChallengeMessage(url) {

        const playerName =
            @json(auth()->user()->name);

        const subjectNames = {

            core_mathematics:
                'Core Mathematics',

            further_mathematics:
                'Further Mathematics'

        };

        const classNames = {

            pre_shs:
                'Pre-SHS',

            basic_10:
                'Basic 10',

            basic_11:
                'Basic 11',

            basic_12:
                'Basic 12',

            wassce_mode:
                'WASSCE Mode'

        };

        const difficulty =
            difficultySelect.value;

        const subject =
            subjectSelect.value;

        const classLevel =
            classLevelSelect.value;

        const difficultyDisplay =
            difficultyNames[
                difficulty
            ];

        const subjectDisplay =
            subjectNames[
                subject
            ];

        const classDisplay =
            classNames[
                classLevel
            ];

        return `${playerName} challenges you! 🏆

${playerName} scored ${score}/10 in the CalMathics Calculator Detective Game.

Class: ${classDisplay}
Subject: ${subjectDisplay}
Level: ${difficultyDisplay}

Can you beat this score? 🧮🎮🔥

Accept the challenge:
${url}

#CalMathics #CalculatorDetective #MathChallenge`;
    }


    /*
    |--------------------------------------------------------------------------
    | SAFE COPY TO CLIPBOARD
    |--------------------------------------------------------------------------
    */
    
    async function copyToClipboard(text) {
    
        if (
            navigator.clipboard &&
            typeof navigator.clipboard.writeText === 'function'
        ) {
            await navigator.clipboard.writeText(text);
            return;
        }
    
        const textArea =
            document.createElement('textarea');
    
        textArea.value =
            text;
    
        textArea.setAttribute(
            'readonly',
            ''
        );
    
        textArea.style.position =
            'fixed';
    
        textArea.style.opacity =
            '0';
    
        document.body.appendChild(
            textArea
        );
    
        textArea.select();
    
        const successful =
            document.execCommand('copy');
    
        document.body.removeChild(
            textArea
        );
    
        if (!successful) {
            throw new Error(
                'Unable to copy automatically. Please copy the challenge link manually.'
            );
        }
    }
    
        /*
        |--------------------------------------------------------------------------
        | SHARE CHALLENGE
        |--------------------------------------------------------------------------
        */
    
        async function shareScore() {
    
            shareButton.disabled =
                true;
    
            shareStatus.style.display =
                'none';
    
            shareStatus.textContent =
                '';
    
            try {
    
                const url =
                    await createChallenge();
    
                const shareMessage =
                    getChallengeMessage(
                        url
                    );
    
                let shared =
                    false;

                if (
                    navigator.share
                ) {

                    try {

                        await navigator.share({

                            title:
                                'CalMathics Calculator Detective Challenge',

                            text:
                                shareMessage

                        });

                        shared = true;

                        shareStatus.textContent =
                            'Challenge shared successfully!';

                    } catch (shareError) {

                        if (
                            shareError &&
                            shareError.name ===
                            'AbortError'
                        ) {
                            return;
                        }

                        shared = false;

                    }

                }

                if (!shared) {

                    await copyToClipboard(
                        shareMessage
                    );

                    shareStatus.textContent =
                        'Challenge message copied! You can paste it into WhatsApp, Facebook or another social platform.';

                }
    
                shareStatus.style.display =
                    'block';
    
            } catch (error) {
    
                if (
                    error.name ===
                    'AbortError'
                ) {
                    return;
                }
    
                console.error(
                    'Challenge sharing error:',
                    error
                );
    
                shareStatus.textContent =
                    friendlyError(
                        error,
                        'We could not create the challenge right now. Please check your connection and try again.'
                    );
    
                shareStatus.style.display =
                    'block';
    
            } finally {
    
                shareButton.disabled =
                    false;
            }
        }


    /*
    |--------------------------------------------------------------------------
    | COPY CHALLENGE LINK
    |--------------------------------------------------------------------------
    */

    async function copyChallengeLink() {

        copyChallengeLinkButton.disabled =
            true;

        shareStatus.style.display =
            'none';

        shareStatus.textContent =
            '';

        try {

            const url =
                await createChallenge();

            await copyToClipboard(
                url
            );

            shareStatus.textContent =
                'Challenge link copied! Paste it into WhatsApp, Facebook or another platform.';

            shareStatus.style.display =
                'block';

        } catch (error) {

            console.error(
                'Copy challenge link error:',
                error
            );

            shareStatus.textContent =
                friendlyError(
                    error,
                    'We could not copy the challenge link. Please check your connection and try again.'
                );

            shareStatus.style.display =
                'block';

        } finally {

            copyChallengeLinkButton.disabled =
                false;
        }
    }


    async function replayGame() {

        completeCard.style.display =
            'none';

        setupCard.style.display =
            'block';

        hideError();

        /*
        | Reset challenge URL because the next game
        | will produce a different result.
        */

        challengeUrl =
            null;

        window.scrollTo({

            top: 0,

            behavior: 'smooth'

        });
    }


    /*
    |--------------------------------------------------------------------------
    | EVENT LISTENERS
    |--------------------------------------------------------------------------
    */

    startButton.addEventListener(
        'click',
        startGame
    );

    nextButton.addEventListener(
        'click',
        nextQuestion
    );

    replayButton.addEventListener(
        'click',
        replayGame
    );

    shareButton.addEventListener(
        'click',
        shareScore
    );

    copyChallengeLinkButton.addEventListener(
        'click',
        copyChallengeLink
    );


    /*
    |--------------------------------------------------------------------------
    | LOAD CHALLENGE SETTINGS
    |--------------------------------------------------------------------------
    */

    loadChallengeSettings();

</script>

    @include('components.cookie-consent')
</body>
</html>