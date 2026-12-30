<x-site-page
    eyebrow="Your account"
    title="Welcome back, {{ auth()->user()->name }}"
    description="{{ auth()->user()->role === 'teacher' ? 'Your CalMathics teacher workspace - AI support, games and classroom-ready programmes.' : 'Pick up where you left off: ask CalMathics AI, play a WASSCE game or learn with other students.' }}"
    :noindex="true"
>
    <style>
        .dash-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .dash-card {
            display: flex; flex-direction: column; gap: 8px;
            padding: 22px; border-radius: 16px;
            border: 1.5px solid var(--line); background: #fff;
            box-shadow: 0 24px 50px -44px rgba(9, 20, 45, 0.6);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .dash-card:hover { transform: translateY(-3px); box-shadow: 0 30px 56px -40px rgba(9, 20, 45, 0.6); }
        .dash-card--accent { grid-column: span 2; color: #fff; background: linear-gradient(150deg, var(--navy-900), #12234A); border-color: #6D8FE8; }
        .dash-card--green { border-color: #7CC7A2; }
        .dash-card--gold { border-color: #E3B84F; }
        .dash-card--purple { border-color: #A98BD8; }
        .dash-card--neutral { border-color: #B9C4DA; }
        .dash-icon {
            width: 42px; height: 42px; border-radius: 11px;
            display: grid; place-items: center;
            background: var(--blue-soft); border: 1px solid #DCE5F8; color: var(--blue-600);
        }
        .dash-card--accent .dash-icon { background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.16); color: var(--gold-bright); }
        .dash-icon svg { width: 21px; height: 21px; }
        .dash-card h2 { font-size: 16.5px; margin-top: 4px; }
        .dash-card p { color: var(--muted); font-size: 13px; line-height: 1.65; }
        .dash-card--accent p { color: #A9B6D2; }
        .dash-link { margin-top: auto; padding-top: 12px; color: var(--blue-600); font-size: 12.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .dash-card--accent .dash-link { color: var(--gold-bright); }
        .dash-link svg { width: 14px; height: 14px; }

        .dash-strip { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        .dash-stat { padding: 16px 18px; border-radius: 14px; background: #fff; border: 1.5px solid var(--line); }
        .dash-stat span { display: block; color: var(--muted); font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; }
        .dash-stat strong { display: block; margin-top: 4px; font-family: 'Sora', sans-serif; font-size: 19px; color: var(--ink); }

        @media (max-width: 900px) {
            .dash-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dash-card--accent { grid-column: span 2; }
        }
        @media (max-width: 600px) {
            .dash-grid { grid-template-columns: minmax(0, 1fr); }
            .dash-card--accent { grid-column: span 1; }
            .dash-strip { grid-template-columns: minmax(0, 1fr); }
        }
    </style>

    <div class="dash-strip">
        <div class="dash-stat">
            <span>Account</span>
            <strong>{{ auth()->user()->phone ? (auth()->user()->dial_code.' '.auth()->user()->phone) : 'Phone account' }}</strong>
        </div>
        <div class="dash-stat">
            <span>Role</span>
            <strong style="text-transform:capitalize;">{{ auth()->user()->role }}</strong>
        </div>
    </div>

    <div class="dash-grid">
        <a href="{{ url('/ai-tutor') }}" class="dash-card dash-card--accent">
            <span class="dash-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4L12 3z"></path><path d="M18.5 15.5l.9 2.1 2.1.9-2.1.9-.9 2.1-.9-2.1-2.1-.9 2.1-.9.9-2.1z"></path></svg>
            </span>
            <h2>CalMathics AI</h2>
            <p>Type a question or snap a photo of it. Get the exact 991ES Plus keys, step by step.</p>
            <span class="dash-link">Ask a question <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
        </a>

        <a href="{{ route('games.index') }}" class="dash-card dash-card--green">
            <span class="dash-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="3"></rect><path d="M7 12h3M8.5 10.5v3M15 11h.01M18 13h.01"></path></svg>
            </span>
            <h2>Learning games</h2>
            <p>Calculator Detective, Chief Examiner, Find the Key and Calculator Race — WASSCE questions each.</p>
            <span class="dash-link">Choose a game <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
        </a>

        @php($peerProfile = auth()->user()->peerProfile)
        <a href="{{ $peerProfile ? route('peer.overview') : route('peer.join') }}" class="dash-card dash-card--gold">
            <span class="dash-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </span>
            <h2>Peer Learning</h2>
            <p>Free academic peer mentoring across Ghana. Learn together, lift others.</p>
            <span class="dash-link">{{ $peerProfile ? 'Open Peer Learning' : 'Join Peer Learning' }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
        </a>

        <a href="{{ route('toolkit') }}" class="dash-card dash-card--purple">
            <span class="dash-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2.5" width="16" height="19" rx="3"></rect><path d="M8 6.5h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path></svg>
            </span>
            <h2>{{ auth()->user()->role === 'teacher' ? 'Teaching resources' : 'The toolkit' }}</h2>
            <p>Calculator procedures, WASSCE-aligned material and guides for the 991ES Plus.</p>
            <span class="dash-link">Open the toolkit <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
        </a>

        <a href="{{ route('profile') }}" class="dash-card dash-card--neutral">
            <span class="dash-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6"></path></svg>
            </span>
            <h2>Profile and account</h2>
            <p>Review your picture, phone number, school and account details.</p>
            <span class="dash-link">Open profile <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
        </a>
    </div>
</x-site-page>