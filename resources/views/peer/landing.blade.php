<x-peer-public-layout
    title="Learn Together. Lift Others."
    description="CalMathics Peer Learning is free academic peer mentoring for SHS students in Ghana. Connect across schools, learn together and lift others."
    active="home"
>
    @push('styles')
        <style>
            .pl-hero {
                position: relative; overflow: hidden; color: #fff;
                padding: 62px 0 66px;
                background:
                    radial-gradient(820px 420px at 84% 0%, rgba(69, 103, 183, 0.5), transparent 62%),
                    radial-gradient(560px 360px at 4% 100%, rgba(212, 167, 44, 0.18), transparent 62%),
                    linear-gradient(180deg, #060D20 0%, #0A1530 66%, #0B1735 100%);
            }
            .pl-hero::before {
                content: ''; position: absolute; inset: 0; pointer-events: none;
                background-image:
                    linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
                background-size: 64px 64px;
                -webkit-mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
                mask-image: radial-gradient(ellipse at 40% 40%, #000 15%, transparent 74%);
            }
            .pl-hero-grid {
                position: relative; z-index: 1;
                display: grid; grid-template-columns: minmax(0, 1.12fr) minmax(0, 0.88fr);
                gap: 46px; align-items: center;
            }
            .pl-hero-badge {
                display: inline-flex; align-items: center; gap: 8px;
                padding: 7px 13px; border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.16);
                background: rgba(255, 255, 255, 0.06);
                color: #C9D6F0; font-size: 10.5px; font-weight: 800;
                letter-spacing: 0.12em; text-transform: uppercase;
            }
            .pl-hero-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--gold-bright); }
            .pl-hero h1 { margin-top: 18px; font-size: clamp(38px, 5.4vw, 64px); letter-spacing: -0.05em; }
            .pl-hero h1 .grad {
                background: linear-gradient(100deg, #8FA6E8 0%, #C7D6FF 42%, #F2CA62 100%);
                -webkit-background-clip: text; background-clip: text; color: transparent;
            }
            .pl-hero-lead { margin-top: 16px; color: #A9B6D2; font-size: 16px; line-height: 1.75; max-width: 570px; }
            .pl-hero-actions { display: flex; flex-wrap: wrap; gap: 11px; margin-top: 26px; }
            .pl-hero-points { display: flex; flex-wrap: wrap; gap: 8px 18px; margin-top: 22px; color: #93A4C6; font-size: 12.5px; }
            .pl-hero-points span { display: inline-flex; align-items: center; gap: 7px; }
            .pl-hero-points svg { width: 14px; height: 14px; color: var(--gold-bright); flex-shrink: 0; }
            .pl-hero-note { margin-top: 18px; color: #7F90B4; font-size: 12px; }
            .pl-hero-note a { color: #C9D6F0; text-decoration: underline; }

            .pl-match { position: relative; }
            .pl-match::before {
                content: ''; position: absolute; inset: 18px -14px -14px 18px;
                border-radius: 24px; background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.07);
            }
            .pl-match-card {
                position: relative; z-index: 1;
                border-radius: 20px; padding: 20px;
                background: rgba(255, 255, 255, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.12);
                box-shadow: 0 40px 80px -46px rgba(0, 0, 0, 0.9);
                -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px);
            }
            .pl-match-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
            .pl-match-title { font-family: 'Sora', sans-serif; font-size: 14px; font-weight: 700; color: #fff; }
            .pl-match-live {
                display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 999px;
                background: rgba(20, 98, 74, 0.25); border: 1px solid rgba(120, 220, 175, 0.3);
                color: #9BE4C6; font-size: 9.5px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase;
            }
            .pl-match-live .dot { width: 6px; height: 6px; border-radius: 50%; background: #62D3A4; }
            .pl-match-person {
                display: flex; align-items: center; gap: 12px; margin-top: 16px;
                padding: 13px; border-radius: 13px; background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }
            .pl-match-avatar {
                width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center;
                font-size: 12px; font-weight: 800; color: #fff; flex-shrink: 0;
                background: linear-gradient(135deg, var(--blue-bright), var(--blue-600));
            }
            .pl-match-avatar--gold { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; }
            .pl-match-name { color: #fff; font-size: 13px; font-weight: 700; }
            .pl-match-meta { color: #9FAFD0; font-size: 11.5px; margin-top: 2px; }
            .pl-match-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 13px; }
            .pl-match-tag {
                padding: 4px 8px; border-radius: 999px; background: rgba(109, 143, 232, 0.14);
                border: 1px solid rgba(109, 143, 232, 0.22); color: #C7D6FF; font-size: 10px; font-weight: 700;
            }
            .pl-match-connect {
                display: flex; align-items: center; justify-content: center; gap: 8px;
                margin: 14px 0; color: var(--gold-bright); font-size: 10.5px; font-weight: 800;
                letter-spacing: 0.1em; text-transform: uppercase;
            }
            .pl-match-connect::before, .pl-match-connect::after {
                content: ''; height: 1px; flex: 1; background: rgba(255, 255, 255, 0.1);
            }
            .pl-match-foot { margin-top: 16px; padding-top: 14px; border-top: 1px solid rgba(255, 255, 255, 0.08); color: #8496B8; font-size: 11px; }

            .pl-feature-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-top: 28px; }
            .pl-feature {
                padding: 22px; border-radius: 17px; background: #fff; border: 1px solid var(--line);
                box-shadow: 0 24px 50px -46px rgba(9, 20, 45, 0.6);
            }
            .pl-feature-icon {
                width: 42px; height: 42px; border-radius: 11px; display: grid; place-items: center;
                background: var(--blue-soft); border: 1px solid #DCE6FB; color: var(--blue-600);
            }
            .pl-feature-icon svg { width: 21px; height: 21px; }
            .pl-feature h3 { margin-top: 13px; font-size: 16px; }
            .pl-feature p { margin-top: 7px; color: var(--muted); font-size: 13px; line-height: 1.7; }

            .pl-step-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-top: 28px; }
            .pl-step { position: relative; padding: 20px; border-radius: 16px; background: #fff; border: 1px solid var(--line); }
            .pl-step-num {
                width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center;
                background: var(--navy-950); color: var(--gold-bright); font-family: 'Sora', sans-serif;
                font-size: 12px; font-weight: 700;
            }
            .pl-step h3 { margin-top: 12px; font-size: 14.5px; }
            .pl-step p { margin-top: 6px; color: var(--muted); font-size: 12.5px; line-height: 1.7; }

            .pl-subject-grid { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 24px; }
            .pl-subject {
                display: inline-flex; align-items: center; gap: 8px; padding: 10px 15px;
                border-radius: 999px; background: #fff; border: 1px solid #D6E0F2;
                color: var(--ink); font-size: 13px; font-weight: 700;
            }
            .pl-subject .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--gold); }

            .pl-safety-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 28px; }
            .pl-safety {
                display: flex; gap: 13px; padding: 18px; border-radius: 15px;
                background: #fff; border: 1px solid var(--line);
            }
            .pl-safety-icon {
                width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center;
                background: var(--success-bg); border: 1px solid #C5E8D8; color: var(--success); flex-shrink: 0;
            }
            .pl-safety-icon svg { width: 19px; height: 19px; }
            .pl-safety h3 { font-size: 14.5px; }
            .pl-safety p { margin-top: 5px; color: var(--muted); font-size: 12.5px; line-height: 1.7; }

            .pl-mentor-band {
                display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
                gap: 30px; align-items: center; padding: 32px; border-radius: 22px;
                color: #fff; background:
                    radial-gradient(520px 260px at 92% 0%, rgba(69, 103, 183, 0.5), transparent 70%),
                    linear-gradient(150deg, var(--navy-900), #12234A);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            .pl-mentor-band h2 { font-size: clamp(24px, 3vw, 32px); }
            .pl-mentor-band p { margin-top: 10px; color: #A9B6D2; font-size: 14px; line-height: 1.75; max-width: 560px; }
            .pl-mentor-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; margin-top: 20px; }
            .pl-mentor-list span { display: inline-flex; align-items: center; gap: 7px; color: #C9D6F0; font-size: 12px; }
            .pl-mentor-list svg { width: 14px; height: 14px; color: var(--gold-bright); flex-shrink: 0; }
            .pl-mentor-actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-end; }

            .pl-faq { display: grid; gap: 9px; margin-top: 26px; max-width: 900px; }
            .pl-faq details {
                background: #fff; border: 1px solid var(--line); border-radius: 13px;
                padding: 0 17px;
            }
            .pl-faq summary {
                cursor: pointer; padding: 15px 0; font-size: 13.5px; font-weight: 700;
                list-style: none; display: flex; align-items: center; justify-content: space-between; gap: 14px;
            }
            .pl-faq summary::-webkit-details-marker { display: none; }
            .pl-faq summary::after { content: '+'; color: var(--blue-600); font-size: 18px; font-weight: 600; }
            .pl-faq details[open] summary::after { content: '−'; }
            .pl-faq p { padding: 0 0 16px; color: var(--muted); font-size: 13px; line-height: 1.75; max-width: 790px; }

            .pl-final {
                padding: 30px; border-radius: 20px; text-align: center;
                background: linear-gradient(135deg, #EEF3FF, #FFF9E8);
                border: 1px solid #DCE6FB;
            }
            .pl-final h2 { font-size: clamp(24px, 3vw, 32px); }
            .pl-final p { margin: 9px auto 0; color: var(--muted); font-size: 14px; max-width: 620px; }
            .pl-final-actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 20px; }

            @media (max-width: 980px) {
                .pl-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 36px; }
                .pl-feature-grid, .pl-step-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                .pl-mentor-band { grid-template-columns: minmax(0, 1fr); }
                .pl-mentor-actions { justify-content: flex-start; }
            }
            @media (max-width: 700px) {
                .pl-hero { padding: 42px 0 46px; }
                .pl-feature-grid, .pl-step-grid, .pl-safety-grid, .pl-mentor-list { grid-template-columns: minmax(0, 1fr); }
                .pl-hero-actions .pl-btn { width: 100%; }
                .pl-match::before { display: none; }
                .pl-mentor-band { padding: 22px; }
            }
        </style>
    @endpush

    <section class="pl-hero">
        <div class="pl-shell pl-hero-grid">
            <div>
                <span class="pl-hero-badge"><span class="dot"></span> Free for all SHS students in Ghana</span>
                <h1>Learn Together.<br><span class="grad">Lift Others.</span></h1>
                <p class="pl-hero-lead">
                    CalMathics Peer Learning connects Senior High School students across Ghana.
                    Get help with difficult subjects, share what you know, and build academic
                    relationships that go beyond your own school.
                </p>

                <div class="pl-hero-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.peer.dashboard') }}" class="pl-btn pl-btn--gold">Open Peer Learning admin</a>
                            <a href="{{ route('peer.guidelines') }}" class="pl-btn pl-btn--ghost">Safety &amp; conduct</a>
                        @else
                            @php($peerProfile = auth()->user()->peerProfile)
                            @if($peerProfile)
                                <a href="{{ route('peer.overview') }}" class="pl-btn pl-btn--gold">Open my dashboard</a>
                                <a href="{{ route('peer.profile') }}" class="pl-btn pl-btn--ghost">My profile</a>
                            @else
                                <a href="{{ route('peer.join') }}" class="pl-btn pl-btn--gold">Complete my profile</a>
                                <a href="{{ route('peer.guidelines') }}" class="pl-btn pl-btn--ghost">Safety &amp; conduct</a>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('phone.register', ['source' => 'peer']) }}" class="pl-btn pl-btn--gold">Join free</a>
                        <a href="{{ route('login') }}" class="pl-btn pl-btn--ghost">I already have an account</a>
                    @endauth
                </div>

                <div class="pl-hero-points">
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                        No Toolkit purchase required
                    </span>
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                        No teacher approval required
                    </span>
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                        Safeguarded and moderated
                    </span>
                </div>

                <p class="pl-hero-note">
                    Read the <a href="{{ route('peer.guidelines') }}">safety and conduct rules</a> before you join.
                </p>
            </div>

            <div class="pl-match" aria-hidden="true">
                <div class="pl-match-card">
                    <div class="pl-match-head">
                        <span class="pl-match-title">A cross-school study match</span>
                        <span class="pl-match-live"><span class="dot"></span> Peer learning</span>
                    </div>

                    <div class="pl-match-person">
                        <span class="pl-match-avatar">S2</span>
                        <div>
                            <div class="pl-match-name">SHS 2 · Physics mentor</div>
                            <div class="pl-match-meta">Approved in Physics · Different school</div>
                        </div>
                    </div>

                    <div class="pl-match-connect">Matched by subject and level</div>

                    <div class="pl-match-person">
                        <span class="pl-match-avatar pl-match-avatar--gold">S1</span>
                        <div>
                            <div class="pl-match-name">SHS 1 · Needs help with Physics</div>
                            <div class="pl-match-meta">Learning goal · Motion and forces</div>
                        </div>
                    </div>

                    <div class="pl-match-tags">
                        <span class="pl-match-tag">Structured sessions</span>
                        <span class="pl-match-tag">Moderated messages</span>
                        <span class="pl-match-tag">Progress tracking</span>
                    </div>

                    <div class="pl-match-foot">No phone numbers. No private addresses. Communication stays inside CalMathics.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="pl-section" id="about">
        <div class="pl-shell">
            <span class="pl-eyebrow">Why Peer Learning</span>
            <h2 class="pl-title">Support that moves in both directions.</h2>
            <p class="pl-lead">
                Every student has something to learn and something to offer. Peer Learning
                makes both possible, especially for students in underserved schools and communities.
            </p>

            <div class="pl-feature-grid">
                <article class="pl-feature">
                    <span class="pl-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </span>
                    <h3>Learn together</h3>
                    <p>Join public discussions and one-to-one sessions with students from other schools and regions.</p>
                </article>

                <article class="pl-feature">
                    <span class="pl-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 6.2L21 10l-6.6 1.8L12 18l-2.4-6.2L3 10l6.6-1.8L12 2z"></path><path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"></path></svg>
                    </span>
                    <h3>Lift others</h3>
                    <p>Become a mentor in the subjects you are strong in. Help another student understand, and strengthen your own mastery.</p>
                </article>

                <article class="pl-feature">
                    <span class="pl-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"></path><path d="M18 20V4"></path><path d="M6 20v-4"></path></svg>
                    </span>
                    <h3>Grow as a leader</h3>
                    <p>Develop communication, teaching and leadership skills, and earn recognition for meaningful academic support.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="pl-section pl-section--white" id="how-it-works">
        <div class="pl-shell">
            <span class="pl-eyebrow">How it works</span>
            <h2 class="pl-title">From joining to your first study session.</h2>
            <p class="pl-lead">A simple path designed for SHS students, with safety built in from the start.</p>

            <div class="pl-step-grid">
                <article class="pl-step">
                    <span class="pl-step-num">1</span>
                    <h3>Join with your CalMathics account</h3>
                    <p>Use your existing account. Peer Learning is free and does not require a Toolkit purchase.</p>
                </article>
                <article class="pl-step">
                    <span class="pl-step-num">2</span>
                    <h3>Build your academic profile</h3>
                    <p>Add your school, SHS level, programme and the subjects you want to learn or support.</p>
                </article>
                <article class="pl-step">
                    <span class="pl-step-num">3</span>
                    <h3>Find a mentor or apply to mentor</h3>
                    <p>Search across schools by subject, level and availability. Mentor status requires an assessment.</p>
                </article>
                <article class="pl-step">
                    <span class="pl-step-num">4</span>
                    <h3>Learn together</h3>
                    <p>Use structured sessions, moderated messages and public discussions to make progress.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="pl-section" id="subjects">
        <div class="pl-shell">
            <span class="pl-eyebrow">Subjects</span>
            <h2 class="pl-title">Help where it matters most.</h2>
            <p class="pl-lead">
                Peer Learning starts with the subjects SHS students ask about most. Students can
                ask for help in one subject and mentor in another.
            </p>

            <div class="pl-subject-grid">
                @forelse($subjects as $subject)
                    <span class="pl-subject"><span class="dot"></span>{{ $subject->name }}</span>
                @empty
                    <p class="pl-note">Subjects are being set up. Please check back shortly.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pl-section pl-section--white" id="safety">
        <div class="pl-shell">
            <span class="pl-eyebrow">Safety first</span>
            <h2 class="pl-title">Built for students, with safeguarding from day one.</h2>
            <p class="pl-lead">
                Peer Learning serves SHS students, including minors. Communication is controlled,
                reported incidents are reviewed, and personal contact details are never shared between students.
            </p>

            <div class="pl-safety-grid">
                <article class="pl-safety">
                    <span class="pl-safety-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <div>
                        <h3>Guardian consent for under-18s</h3>
                        <p>Students under 18 need a parent or guardian to consent before taking part.</p>
                    </div>
                </article>
                <article class="pl-safety">
                    <span class="pl-safety-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path></svg>
                    </span>
                    <div>
                        <h3>Moderated communication</h3>
                        <p>Messages stay inside structured sessions. Phone numbers, emails and social handles are blocked.</p>
                    </div>
                </article>
                <article class="pl-safety">
                    <span class="pl-safety-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0z"></path><path d="M12 9v4"></path><path d="M12 17h.01"></path></svg>
                    </span>
                    <div>
                        <h3>Reporting and blocking</h3>
                        <p>Every student can report inappropriate content or behaviour and block another student.</p>
                    </div>
                </article>
                <article class="pl-safety">
                    <span class="pl-safety-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6"></path></svg>
                    </span>
                    <div>
                        <h3>School affiliation checks</h3>
                        <p>Students select a school from a managed directory and can verify their school independently.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="pl-section pl-section--tight">
        <div class="pl-shell">
            <div class="pl-mentor-band">
                <div>
                    <span class="pl-eyebrow" style="color: var(--gold-bright);">Become a peer mentor</span>
                    <h2>Share what you know. Build skills that last.</h2>
                    <p>
                        Mentors are students too. You choose the subjects you can support, set your
                        availability, and help another student make progress. Approval is based on
                        subject knowledge, not on buying a product or getting a teacher's signature.
                    </p>
                    <div class="pl-mentor-list">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg> Subject assessment</span>
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg> Flexible availability</span>
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg> Points and badges</span>
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg> Certificates for qualifying mentors</span>
                    </div>
                </div>
                <div class="pl-mentor-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.peer.dashboard') }}" class="pl-btn pl-btn--gold">Open Peer Learning admin</a>
                        @else
                            <a href="{{ auth()->user()->peerProfile ? route('peer.overview') : route('peer.join') }}" class="pl-btn pl-btn--gold">Continue to Peer Learning</a>
                        @endif
                    @else
                        <a href="{{ route('phone.register', ['source' => 'peer']) }}" class="pl-btn pl-btn--gold">Create a free account</a>
                        <a href="{{ route('peer.guidelines') }}" class="pl-btn pl-btn--ghost">Read the rules</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="pl-section pl-section--white" id="faq">
        <div class="pl-shell">
            <span class="pl-eyebrow">Questions</span>
            <h2 class="pl-title">What students and parents ask.</h2>

            <div class="pl-faq">
                <details>
                    <summary>Is Peer Learning really free?</summary>
                    <p>Yes. Peer Learning is free for all eligible SHS students in Ghana. It does not require a CalMathics Toolkit purchase, a subscription, or any other payment.</p>
                </details>
                <details>
                    <summary>Do I need a teacher to approve me?</summary>
                    <p>No. Teacher approval from a mentor's school is not required to participate. CalMathics manages mentor applications, assessment and safeguarding directly.</p>
                </details>
                <details>
                    <summary>Can I be a mentor and a mentee at the same time?</summary>
                    <p>Yes. You can ask for help in one subject and mentor in another. Your subjects and mentoring capabilities are managed separately on your profile.</p>
                </details>
                <details>
                    <summary>Who can join?</summary>
                    <p>Students in Senior High Schools across Ghana, including Pre-SHS, SHS 1, SHS 2 and SHS 3. Students from different schools and regions can connect.</p>
                </details>
                <details>
                    <summary>Is it safe for minors?</summary>
                    <p>Peer Learning is designed with safeguarding from the start. Under-18s need guardian consent, communication stays on the platform, personal contact details are blocked, and students can report or block others. CalMathics administrators oversee reports and moderation.</p>
                </details>
                <details>
                    <summary>How are mentors chosen?</summary>
                    <p>Interested students apply and choose the subjects they want to support. CalMathics reviews the application and subject assessment before approving mentor status. Not every applicant is approved automatically.</p>
                </details>
                <details>
                    <summary>Will my phone number be shown to other students?</summary>
                    <p>No. Other students see your display name, handle, school, level and subjects, not your phone number, email or address. Communication happens inside the platform.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="pl-section pl-section--tight">
        <div class="pl-shell">
            <div class="pl-final">
                <h2>Your next study partner could be in another school.</h2>
                <p>Join a nationwide community of students who learn together and lift others.</p>
                <div class="pl-final-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.peer.dashboard') }}" class="pl-btn pl-btn--blue">Open Peer Learning admin</a>
                        @else
                            <a href="{{ auth()->user()->peerProfile ? route('peer.overview') : route('peer.join') }}" class="pl-btn pl-btn--blue">
                                {{ auth()->user()->peerProfile ? 'Open my dashboard' : 'Complete my profile' }}
                            </a>
                        @endif
                    @else
                        <a href="{{ route('phone.register', ['source' => 'peer']) }}" class="pl-btn pl-btn--blue">Join free</a>
                        <a href="{{ route('login') }}" class="pl-btn pl-btn--outline">Sign in</a>
                    @endauth
                    <a href="{{ route('peer.guidelines') }}" class="pl-btn pl-btn--outline">Safety &amp; conduct</a>
                </div>
            </div>
        </div>
    </section>
</x-peer-public-layout>
