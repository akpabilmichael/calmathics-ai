<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        {{ $challenge->game_name }} Challenge | CalMathics
    </title>

    <style>
        :root {
            --cal-blue: #0057b8;
            --cal-gold: #f4b400;
            --text: #1c2a38;
            --muted: #667085;
            --background: #f7f9fc;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: var(--background);
            color: var(--text);

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 24px;
        }

        .challenge-card {
            width: 100%;
            max-width: 520px;

            background: var(--white);

            border-radius: 16px;

            padding: 32px 26px;

            text-align: center;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .brand {
            font-size: 24px;
            font-weight: 900;

            margin-bottom: 22px;
        }

        .brand-cal {
            color: var(--cal-blue);
        }

        .brand-mathics {
            color: var(--cal-gold);
        }

        .challenge-icon {
            font-size: 52px;
            margin-bottom: 12px;
        }

        .challenge-card h1 {
            margin: 0 0 12px;

            font-size: 26px;

            color: var(--cal-blue);
        }

        .challenge-text {
            margin: 0 auto 24px;

            max-width: 430px;

            font-size: 16px;
            line-height: 1.6;

            color: var(--muted);
        }

        .player-name {
            color: var(--text);
            font-weight: 800;
        }

        .score-box {
            margin: 22px auto;

            padding: 20px;

            border-radius: 12px;

            background: #f8f9fb;

            border: 2px solid var(--cal-gold);
        }

        .score {
            font-size: 48px;
            font-weight: 900;

            color: var(--cal-blue);

            line-height: 1;
        }

        .settings {
            display: grid;

            gap: 10px;

            margin-top: 18px;

            text-align: left;
        }

        .setting {
            display: flex;
            justify-content: space-between;
            gap: 15px;

            padding: 11px 13px;

            border: 1px solid var(--border);
            border-radius: 8px;

            background: white;

            font-size: 14px;
        }

        .setting-label {
            color: var(--muted);
        }

        .setting-value {
            font-weight: 800;
            color: var(--text);
            text-align: right;
        }

        .challenge-question {
            margin: 24px 0;

            font-size: 19px;
            font-weight: 800;
        }

        .play-button {
            display: inline-block;

            width: 100%;

            padding: 14px 22px;

            border: 0;
            border-radius: 9px;

            background: var(--cal-blue);
            color: white;

            font-size: 16px;
            font-weight: 800;

            text-decoration: none;

            cursor: pointer;
        }

        .play-button:hover {
            background: #004797;
        }

        .footer {
            margin-top: 22px;

            font-size: 13px;

            color: var(--muted);
        }

        @media (max-width: 480px) {

            body {
                padding: 16px;
            }

            .challenge-card {
                padding: 28px 20px;
            }

            .challenge-card h1 {
                font-size: 23px;
            }

            .score {
                font-size: 42px;
            }

            .setting {
                flex-direction: column;
                gap: 3px;
            }

            .setting-value {
                text-align: left;
            }
        }
    </style>

    @include('components.mobile-styles')
</head>

<body>

@php

    $subjectNames = [
        'core_mathematics' =>
            'Core Mathematics',

        'further_mathematics' =>
            'Further Mathematics',
    ];

    $classNames = [
        'pre_shs' =>
            'Pre-SHS',

        'basic_10' =>
            'Basic 10',

        'basic_11' =>
            'Basic 11',

        'basic_12' =>
            'Basic 12',

        'wassce_mode' =>
            'WASSCE Mode',
    ];

    $difficultyNames = [
        'easy' =>
            'Beginner',

        'medium' =>
            'Master',

        'hard' =>
            'Grandmaster',
    ];

    $subject =
        $subjectNames[$challenge->subject]
        ?? $challenge->subject
        ?? 'Not specified';

    $classLevel =
        $classNames[$challenge->class_level]
        ?? $challenge->class_level
        ?? 'Not specified';

    $difficulty =
        $difficultyNames[$challenge->difficulty]
        ?? $challenge->difficulty;

@endphp

<main class="challenge-card">

    <div class="brand">
        <span class="brand-cal">Cal</span><span class="brand-mathics">Mathics</span>
    </div>

    <div class="challenge-icon">
        🏆
    </div>

    <h1>
        {{ $challenge->user->name }} challenges you!
    </h1>

    <p class="challenge-text">

        <span class="player-name">
            {{ $challenge->user->name }}
        </span>

        just scored

        <strong>
            {{ $challenge->score }}/{{ $challenge->total_questions }}
        </strong>

        in the

        <strong>
            CalMathics {{ $challenge->game_name }} Game
        </strong>.

        🧮🎮🔥

    </p>

    <div class="score-box">

        <div class="score">
            {{ $challenge->score }}/{{ $challenge->total_questions }}
        </div>

        <div class="settings">

            <div class="setting">

                <span class="setting-label">
                    Class
                </span>

                <span class="setting-value">
                    {{ $classLevel }}
                </span>

            </div>

            <div class="setting">

                <span class="setting-label">
                    Subject
                </span>

                <span class="setting-value">
                    {{ $subject }}
                </span>

            </div>

            <div class="setting">

                <span class="setting-label">
                    Level
                </span>

                <span class="setting-value">
                    {{ $difficulty }}
                </span>

            </div>

        </div>

    </div>

    <div class="challenge-question">
        Can you beat this score?
    </div>

    @php
        $challengeSettings = [
            'subject' => $challenge->subject,
            'class_level' => $challenge->class_level,
            'difficulty' => $challenge->difficulty,
        ];

        $playRoute = match ($challenge->game_name) {
            'Chief Examiner' => route('games.chief-examiner', $challengeSettings),
            'Find the Key' => route('games.key-game', array_merge([
                'game' => 'find-the-key',
            ], $challengeSettings)),
            'Calculator Race' => route('games.key-game', array_merge([
                'game' => 'calculator-race',
            ], $challengeSettings)),
            'The Calculator Keyboard' => route('games.key-game', array_merge([
                'game' => 'calculator-keyboard',
            ], $challengeSettings)),
            default => route('games.calculator-detective', $challengeSettings),
        };
    @endphp

    <a
        href="{{ $playRoute }}"
        class="play-button">

        🎮 Accept Challenge

    </a>

    <div class="footer">
        Learn Smarter, Not Harder
    </div>

</main>

    @include('components.cookie-consent')
</body>
</html>