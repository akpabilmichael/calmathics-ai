@php
    $peerUrl = auth()->check()
        ? (auth()->user()->peerProfile ? route('peer.overview') : route('peer.join'))
        : route('phone.register', ['source' => 'peer']);
@endphp

<x-site-page
    title="Learning Resources"
    eyebrow="One account. Three ways to learn."
    description="Use one CalMathics account to ask the CalMathics AI tutor, play WASSCE calculator games and join free Peer Learning with other Ghanaian SHS students."
    :keywords="['CalMathics learning resources', 'WASSCE study resources Ghana', 'CalMathics AI and games', 'Peer Learning']"
    schema-type="CollectionPage"
>
    @push('styles')
        <style>
            .lr-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
            .lr-card {
                display: flex; flex-direction: column; gap: 12px; padding: 24px;
                background: #fff; border: 1.5px solid var(--line); border-radius: 18px;
                box-shadow: 0 30px 60px -50px rgba(9, 20, 45, 0.55);
                transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .lr-card:hover { transform: translateY(-3px); box-shadow: 0 34px 60px -42px rgba(9, 20, 45, 0.55); }
            .lr-icon {
                width: 46px; height: 46px; border-radius: 13px; display: grid; place-items: center;
                background: var(--blue-soft); color: var(--blue-600);
            }
            .lr-card--gold { border-color: #E3B84F; }
            .lr-card--gold .lr-icon { background: #FFF8E4; color: #8A5A08; }
            .lr-card--peer { border-color: #7CC7A2; }
            .lr-card--peer .lr-icon { background: #EAF8F1; color: #14624A; }
            .lr-card--navy { color: #fff; border-color: #6D8FE8; background: linear-gradient(150deg, #0B1735, #12234A); }
            .lr-card--navy .lr-icon { background: rgba(255, 255, 255, 0.1); color: var(--gold-bright); }
            .lr-card--navy p { color: #A9B6D2; }
            .lr-card h2 { font-size: 18px; }
            .lr-card p { color: var(--muted); font-size: 13.5px; line-height: 1.7; }
            .lr-link {
                margin-top: auto; display: inline-flex; align-items: center; gap: 7px;
                color: var(--blue-600); font-size: 13px; font-weight: 800;
            }
            .lr-card--navy .lr-link { color: var(--gold-bright); }
            .lr-note {
                margin-top: 22px; padding: 18px 20px; border-radius: 14px;
                background: #F8FAFF; border: 1px solid #DCE6FB;
                display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
            }
            .lr-note strong { font-family: 'Sora', sans-serif; }
            .lr-note span { color: var(--muted); font-size: 13px; }
            @media (max-width: 860px) { .lr-grid { grid-template-columns: minmax(0, 1fr); } }
        </style>
    @endpush

    <div class="lr-grid">
        <article class="lr-card lr-card--navy">
            <span class="lr-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4L12 3z"></path><path d="M18.5 15.5l.9 2.1 2.1.9-2.1.9-.9 2.1-.9-2.1-2.1-.9 2.1-.9.9-2.1z"></path></svg>
            </span>
            <h2>CalMathics AI</h2>
            <p>Ask a maths or calculator question and get a clear, step-by-step explanation.</p>
            <a href="{{ url('/ai-tutor') }}" class="lr-link">Open CalMathics AI →</a>
        </article>

        <article class="lr-card lr-card--gold">
            <span class="lr-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="3"></rect><path d="M7 12h3M8.5 10.5v3M15 11h.01M18 13h.01"></path></svg>
            </span>
            <h2>Learning Games</h2>
            <p>Practise calculator skills with WASSCE-style games and challenge other students.</p>
            <a href="{{ route('games.index') }}" class="lr-link">Play a game →</a>
        </article>

        <article class="lr-card lr-card--peer">
            <span class="lr-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </span>
            <h2>Peer Learning</h2>
            <p>Find a mentor, become a mentor or ask a question in the public discussions.</p>
            <a href="{{ $peerUrl }}" class="lr-link">
                @if(auth()->check() && auth()->user()->peerProfile)
                    Open my peer dashboard
                @elseif(auth()->check())
                    Start peer learning
                @else
                    Join peer learning
                @endif
                →
            </a>
        </article>
    </div>

    <div class="lr-note">
        <div>
            <strong>One CalMathics account for everything.</strong>
            <span>Sign in once and move between the AI tutor, games and Peer Learning without creating another account.</span>
        </div>
        @guest
            <a href="{{ route('register') }}" style="padding:10px 16px;border-radius:9px;background:linear-gradient(135deg,var(--blue-bright),var(--blue));color:#fff;font-size:13px;font-weight:800;">Create a free account</a>
        @endguest
    </div>
</x-site-page>
