<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalMathics</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;
            color: #0f172a;
            background: radial-gradient(ellipse at top, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
            min-height: 100vh;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            padding: 16px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            flex-wrap: wrap;
            gap: 10px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.6px;
        }

        .logo .blue {
            color: #4567b7;
        }

        .logo .gold {
            color: #d4a72c;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            font-size: 14.5px;
            font-weight: 500;
            color: #475569;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #4567b7;
        }

        .nav-links a:not(.login-btn):not(.register-btn):hover::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #4567b7, #d4a72c);
            border-radius: 2px;
        }

        .login-btn {
            border: 1.5px solid #4567b7;
            color: #4567b7 !important;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .login-btn:hover {
            background: #4567b7;
            color: white !important;
            box-shadow: 0 4px 12px rgba(69, 103, 183, 0.25);
        }

        .register-btn {
            background: linear-gradient(135deg, #4567b7 0%, #34549e 100%);
            color: white !important;
            padding: 8px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(69, 103, 183, 0.28);
        }

        .register-btn:hover {
            box-shadow: 0 6px 20px rgba(69, 103, 183, 0.38);
            transform: translateY(-2px);
        }

        /* MAIN CONTAINER */
        .container {
            max-width: 1340px;
            margin: 0 auto;
            padding: 70px 6% 90px;
        }

        /* MAIN LAYOUT - TWO CARDS SIDE BY SIDE */
        .main-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 36px;
            align-items: stretch;
        }

        /* CARD 1 - LEARNING TOOLS */
        .learning-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 24px;
            padding: 52px 46px;
            box-shadow: 
                0 20px 60px rgba(15, 23, 42, 0.08),
                0 0 0 1px rgba(226, 232, 240, 0.6);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .learning-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #4567b7, #d4a72c, #4567b7);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .card-header h1 {
            font-size: 36px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
            letter-spacing: -0.7px;
            line-height: 1.2;
        }

        .card-header p {
            font-size: 17px;
            color: #64748b;
            font-weight: 500;
        }

        .tools-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
            flex: 1;
        }

        .tool-btn {
            position: relative;
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 38px 36px;
            border-radius: 18px;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border: 1px solid transparent;
        }

        .tool-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 18px;
            padding: 1px;
            background: linear-gradient(135deg, rgba(255,255,255,0.4), rgba(255,255,255,0.1));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .tool-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }

        .tool-btn:hover::after {
            left: 100%;
        }

        .tool-btn:hover {
            transform: translateX(10px) scale(1.01);
            box-shadow: 0 20px 60px rgba(69, 103, 183, 0.35);
        }

        .ai-tutor-btn {
            background: linear-gradient(135deg, #4567b7 0%, #2a3f7a 100%);
            color: white;
            box-shadow: 0 12px 40px rgba(69, 103, 183, 0.32);
        }

        .games-btn {
            background: linear-gradient(135deg, #d4a72c 0%, #8b7320 100%);
            color: white;
            box-shadow: 0 12px 40px rgba(212, 167, 44, 0.32);
        }

        .tool-icon {
            font-size: 56px;
            filter: drop-shadow(0 6px 16px rgba(0, 0, 0, 0.3));
            z-index: 1;
            flex-shrink: 0;
            position: relative;
        }

        .tool-content {
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 1;
            position: relative;
        }

        .tool-label {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .tool-subtitle {
            font-size: 15px;
            font-weight: 500;
            opacity: 0.95;
        }

        .tool-arrow {
            margin-left: auto;
            font-size: 24px;
            z-index: 1;
            position: relative;
            transition: transform 0.3s ease;
        }

        .tool-btn:hover .tool-arrow {
            transform: translateX(6px);
        }

        /* CARD 2 - TOOLKIT */
        .toolkit-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 24px;
            padding: 52px 46px;
            box-shadow: 
                0 20px 60px rgba(15, 23, 42, 0.08),
                0 0 0 1px rgba(226, 232, 240, 0.6);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 30px;
        }

        .toolkit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #d4a72c, #4567b7, #d4a72c);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        .toolkit-card-header h2 {
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
            letter-spacing: -0.7px;
        }

        .toolkit-card-header p {
            font-size: 17px;
            color: #64748b;
            font-weight: 500;
        }

        .toolkit-image-container {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 0;
        }

        .toolkit-image-wrapper {
            width: 100%;
            max-width: 360px;
            background: radial-gradient(circle at center, #ffffff 0%, #f1f5f9 100%);
            border-radius: 20px;
            padding: 42px;
            box-shadow: 
                0 16px 50px rgba(15, 23, 42, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.4s ease;
            position: relative;
        }

        .toolkit-image-wrapper:hover {
            transform: scale(1.03);
            box-shadow: 
                0 24px 70px rgba(15, 23, 42, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .toolkit-image {
            width: 100%;
            height: auto;
            max-height: 320px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            filter: drop-shadow(0 12px 36px rgba(15, 23, 42, 0.18));
        }

        .buy-toolkit-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #4567b7 0%, #2a3f7a 100%);
            color: white;
            padding: 16px 48px;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 8px 28px rgba(69, 103, 183, 0.36);
            letter-spacing: 0.2px;
            position: relative;
            overflow: hidden;
        }

        .buy-toolkit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transition: left 0.5s ease;
        }

        .buy-toolkit-btn:hover::before {
            left: 100%;
        }

        .buy-toolkit-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 14px 40px rgba(69, 103, 183, 0.5);
        }

        .btn-arrow {
            transition: transform 0.3s ease;
        }

        .buy-toolkit-btn:hover .btn-arrow {
            transform: translateX(4px);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, #0f172a 0%, #020617 100%);
            color: #94a3b8;
            text-align: center;
            padding: 36px 20px;
            font-size: 14px;
            margin-top: 100px;
            border-top: 1px solid rgba(148, 163, 184, 0.1);
        }

        footer strong {
            color: white;
            font-weight: 700;
        }

        /* RESPONSIVE */
        @media (max-width: 1140px) {
            .main-layout {
                grid-template-columns: 1fr;
                gap: 32px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 14px 16px;
            }

            .logo {
                font-size: 24px;
            }

            .nav-links {
                gap: 14px;
                font-size: 13px;
            }

            .nav-links a {
                font-size: 13px;
            }

            .login-btn,
            .register-btn {
                padding: 7px 14px;
            }

            .container {
                padding: 50px 16px 70px;
            }

            .learning-card,
            .toolkit-card {
                padding: 38px 28px;
                border-radius: 20px;
            }

            .card-header h1 {
                font-size: 30px;
            }

            .card-header p {
                font-size: 16px;
            }

            .tool-btn {
                padding: 30px 26px;
                gap: 16px;
            }

            .tool-icon {
                font-size: 48px;
            }

            .tool-label {
                font-size: 26px;
            }

            .tool-subtitle {
                font-size: 14px;
            }

            .tool-arrow {
                font-size: 20px;
            }

            .toolkit-card-header h2 {
                font-size: 30px;
            }

            .toolkit-card-header p {
                font-size: 16px;
            }

            .toolkit-image-wrapper {
                max-width: 300px;
                padding: 32px;
            }

            .buy-toolkit-btn {
                font-size: 16px;
                padding: 14px 40px;
            }
        }

        @media (max-width: 520px) {
            .nav-links {
                gap: 10px;
                width: 100%;
                justify-content: center;
            }

            .learning-card,
            .toolkit-card {
                padding: 32px 24px;
            }

            .tool-btn {
                flex-direction: column;
                text-align: center;
                gap: 14px;
                padding: 28px 22px;
            }

            .tool-content {
                align-items: center;
            }

            .tool-label {
                font-size: 24px;
            }

            .tool-arrow {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- NAVIGATION -->
    <nav class="navbar">
        <a href="/" class="logo">
            <span class="blue">Cal</span><span class="gold">Mathics</span>
        </a>

        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/toolkit">Toolkit</a>
            <a href="/programs">Programs</a>
            <a href="/time">TiME</a>
            <a href="/ai-tutor">AI Tutor</a>
            <a href="/games">Games</a>
            <a href="/about">About</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="login-btn" style="background: none; cursor: pointer; font-family: inherit;">Logout</button>
                </form>
            @else
                <a href="/login" class="login-btn">Login</a>
                <a href="/register" class="register-btn">Register</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        <div class="main-layout">
            <!-- CARD 1 - LEARNING TOOLS -->
            <section class="learning-card">
                <div class="card-header">
                    <h1>Learning Tools</h1>
                    <p>Interactive resources to master mathematics</p>
                </div>

                <div class="tools-grid">
                    <a href="/ai-tutor" class="tool-btn ai-tutor-btn">
                        <div class="tool-icon">🤖</div>
                        <div class="tool-content">
                            <div class="tool-label">AI Tutor</div>
                            <div class="tool-subtitle">Personalized guidance with Sir Akpa</div>
                        </div>
                        <div class="tool-arrow">→</div>
                    </a>
                    <a href="/games" class="tool-btn games-btn">
                        <div class="tool-icon">🎮</div>
                        <div class="tool-content">
                            <div class="tool-label">Games</div>
                            <div class="tool-subtitle">Master concepts through challenges</div>
                        </div>
                        <div class="tool-arrow">→</div>
                    </a>
                </div>
            </section>

            <!-- CARD 2 - TOOLKIT -->
            <section class="toolkit-card">
                <div class="toolkit-card-header">
                    <h2>CalMathics Toolkit</h2>
                    <p>Master your scientific calculator for WASSCE success</p>
                </div>
                <div class="toolkit-image-container">
                    <div class="toolkit-image-wrapper">
                        <img src="{{ asset('calmathics-toolkit-exterior.png') }}" alt="CalMathics Toolkit" class="toolkit-image">
                    </div>
                </div>
                <a href="{{ route('checkout') }}" class="buy-toolkit-btn">
                    <span>Buy Toolkit</span>
                    <span class="btn-arrow">→</span>
                </a>
            </section>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <strong>CalMathics</strong> — Learn Smarter, Not Harder.
    </footer>
</body>
</html>
