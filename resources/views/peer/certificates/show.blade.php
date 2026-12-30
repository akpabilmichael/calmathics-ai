<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060D20">
    <title>{{ $certificate->title }} | CalMathics Peer Learning</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|sora:500,600,700,800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #060D20;
            --navy-800: #12234A;
            --blue: #4567B7;
            --blue-bright: #6D8FE8;
            --gold: #D4A72C;
            --gold-bright: #F2CA62;
            --ink: #0B1533;
            --muted: #5D6B8A;
            --line: #E3E8F1;
            --surface: #F6F8FC;
            --danger: #8A2C1D;
            --danger-bg: #FFF4F1;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--surface); color: var(--ink); line-height: 1.65; -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; line-height: 1.15; letter-spacing: -0.03em; }
        p { margin: 0; }
        a { color: var(--blue); }
        .toolbar {
            max-width: 960px; margin: 0 auto; padding: 20px 22px 0;
            display: flex; flex-wrap: wrap; gap: 8px; justify-content: space-between; align-items: center;
        }
        .toolbar-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            min-height: 40px; padding: 9px 15px; border-radius: 9px; border: 1px solid #C9D3E6;
            background: #fff; color: var(--blue); font-size: 12.5px; font-weight: 800; cursor: pointer;
        }
        .btn--primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); border-color: transparent; color: #fff; }
        .cert-wrap { max-width: 960px; margin: 18px auto 40px; padding: 0 22px; }
        .certificate {
            position: relative; overflow: hidden; background: #fff;
            border: 1px solid var(--line); border-radius: 22px;
            padding: 46px 50px; box-shadow: 0 30px 70px -50px rgba(9,20,45,.6);
        }
        .certificate::before {
            content: ''; position: absolute; inset: 0; pointer-events: none;
            border: 10px solid transparent;
            border-image: linear-gradient(135deg, var(--gold), #fff6d8, var(--gold)) 1;
        }
        .cert-inner { position: relative; z-index: 1; border: 1px solid #EDE3C3; border-radius: 14px; padding: 38px 40px; text-align: center; }
        .brand { display: inline-flex; align-items: center; gap: 10px; }
        .brand-mark {
            width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; color: #fff;
            background: linear-gradient(145deg, var(--blue-bright), var(--blue));
        }
        .brand-name { font-family: 'Sora', sans-serif; font-size: 21px; font-weight: 700; color: var(--ink); }
        .brand-name .gold { color: var(--gold); }
        .cert-eyebrow { margin-top: 20px; font-size: 10.5px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--muted); }
        .cert-title { margin-top: 10px; font-size: clamp(26px, 4vw, 40px); color: var(--navy); }
        .cert-subtitle { margin-top: 8px; color: var(--muted); font-size: 14px; }
        .recipient { margin-top: 26px; font-family: 'Sora', sans-serif; font-size: clamp(25px, 4vw, 36px); color: var(--blue); font-weight: 700; }
        .cert-body { margin-top: 14px; color: #33415C; font-size: 14px; max-width: 620px; margin-left: auto; margin-right: auto; }
        .cert-meta { margin-top: 28px; display: flex; flex-wrap: wrap; justify-content: center; gap: 26px; text-align: left; }
        .cert-meta div { min-width: 140px; }
        .cert-meta span { display: block; color: var(--muted); font-size: 9.5px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .cert-meta strong { display: block; margin-top: 3px; font-size: 12.5px; color: var(--ink); }
        .cert-footer { margin-top: 34px; padding-top: 16px; border-top: 1px solid #EDE3C3; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; color: var(--muted); font-size: 10.5px; }
        .cert-footer a { color: var(--blue); overflow-wrap: anywhere; }
        .revoked {
            margin: 18px auto 0; max-width: 620px; padding: 12px 14px; border-radius: 10px;
            background: var(--danger-bg); border: 1px solid #F3C9C2; color: var(--danger); font-size: 12.5px; font-weight: 700;
        }
        .motto { margin-top: 18px; color: var(--gold); font-weight: 800; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; }
        @media (max-width: 700px) {
            .certificate { padding: 18px; border-radius: 16px; }
            .cert-inner { padding: 24px 16px; }
            .cert-meta { gap: 14px; }
            .toolbar { padding: 14px 16px 0; }
            .cert-wrap { padding: 0 16px; }
        }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .cert-wrap { margin: 0; padding: 0; max-width: none; }
            .certificate { border: 0; box-shadow: none; border-radius: 0; padding: 0; }
            .certificate::before { display: none; }
            .cert-inner { border: 2px solid #D4A72C; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('peer.achievements.index') }}" class="btn">Back to achievements</a>
        <div class="toolbar-actions">
            @if($certificate->isIssued())
                <button type="button" class="btn btn--primary" onclick="window.print()">Print / save as PDF</button>
            @endif
            <a href="{{ route('peer.certificates.verify', $certificate->verification_token) }}" class="btn" target="_blank" rel="noopener">Verify online</a>
        </div>
    </div>

    <main class="cert-wrap">
        <article class="certificate">
            <div class="cert-inner">
                <div class="brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2.5" width="16" height="19" rx="3"></rect>
                            <path d="M8 6.5h8"></path>
                            <path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path>
                        </svg>
                    </span>
                    <span class="brand-name">Cal<span class="gold">Mathics</span></span>
                </div>

                <div class="cert-eyebrow">CalMathics Peer Learning · Certificate of Recognition</div>
                <h1 class="cert-title">{{ $certificate->title }}</h1>
                <p class="cert-subtitle">This certificate is proudly presented to</p>

                <div class="recipient">{{ $certificate->user?->peerProfile?->display_name ?? $certificate->user?->name }}</div>

                <p class="cert-body">
                    @if($certificate->type === \App\Enums\Peer\CertificateType::MentorHours)
                        For completing {{ $certificate->sessions_count }} confirmed peer mentoring session(s) and supporting other students' academic progress through CalMathics Peer Learning.
                    @elseif($certificate->type === \App\Enums\Peer\CertificateType::OutstandingMentor)
                        In recognition of outstanding peer mentoring contribution, academic support and positive impact on other students through CalMathics Peer Learning.
                    @else
                        For participation in CalMathics Peer Learning and commitment to learning together and lifting others.
                    @endif
                </p>

                <div class="cert-meta">
                    <div>
                        <span>Issued</span>
                        <strong>{{ $certificate->issued_at?->format('F j, Y') }}</strong>
                    </div>
                    @if($certificate->period_start || $certificate->period_end)
                        <div>
                            <span>Period</span>
                            <strong>{{ $certificate->period_start?->format('M Y') ?? '—' }} – {{ $certificate->period_end?->format('M Y') ?? '—' }}</strong>
                        </div>
                    @endif
                    <div>
                        <span>Certificate number</span>
                        <strong>{{ $certificate->certificate_number }}</strong>
                    </div>
                    <div>
                        <span>Status</span>
                        <strong>{{ $certificate->status?->label() }}</strong>
                    </div>
                </div>

                @if(! $certificate->isIssued())
                    <div class="revoked">This certificate has been revoked and is not valid for verification.</div>
                @endif

                <div class="motto">Learn Together. Lift Others.</div>

                <div class="cert-footer">
                    <span>Verify: <a href="{{ $certificate->verificationUrl() }}">{{ $certificate->verificationUrl() }}</a></span>
                    <span>CalMathics EdTech Ltd · Ghana</span>
                </div>
            </div>
        </article>
    </main>
</body>
</html>
