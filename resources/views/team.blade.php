<x-site-page
    eyebrow="Our Team"
    title="Meet the CalMathics Team"
    description="Meet the people leading CalMathics and see how the team is structured."
    :keywords="['CalMathics team', 'CalMathics Ghana founders', 'mathematics education team Ghana']"
>
    <style>
        .team-intro {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
            gap: 34px;
            align-items: center;
            padding: 38px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 22px;
            color: #fff;
            background:
                radial-gradient(560px 260px at 88% 0%, rgba(212, 167, 44, 0.18), transparent 62%),
                linear-gradient(145deg, #0B1735, #12234A);
            box-shadow: 0 34px 66px -44px rgba(9, 20, 45, 0.65);
        }
        .team-intro::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 46px 46px;
            -webkit-mask-image: radial-gradient(ellipse at 76% 30%, #000 12%, transparent 68%);
            mask-image: radial-gradient(ellipse at 76% 30%, #000 12%, transparent 68%);
        }
        .team-intro-copy,
        .team-pillars { position: relative; z-index: 1; }
        .team-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--gold-bright);
        }
        .team-kicker::before {
            content: '';
            width: 16px;
            height: 2px;
            border-radius: 2px;
            background: var(--gold-bright);
        }
        .team-intro h2 { margin-top: 12px; max-width: 470px; font-size: clamp(26px, 3.2vw, 36px); }
        .team-intro p { margin-top: 12px; max-width: 470px; color: #A9B6D2; font-size: 14px; line-height: 1.7; }
        .team-motto {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            padding: 7px 12px;
            border-radius: 999px;
            border: 1px solid rgba(242, 202, 98, 0.3);
            background: rgba(212, 167, 44, 0.12);
            color: var(--gold-bright);
            font-size: 11.5px;
            font-weight: 700;
        }
        .team-motto .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold-bright); }
        .team-pillars { display: grid; gap: 10px; }
        .team-pillar {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 15px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.09);
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .team-pillar:hover { transform: translateX(3px); background: rgba(255, 255, 255, 0.08); }
        .team-pillar-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(242, 202, 98, 0.14);
            color: var(--gold-bright);
        }
        .team-pillar-icon svg { width: 19px; height: 19px; }
        .team-pillar strong { display: block; color: #fff; font-size: 13.5px; }
        .team-pillar span { display: block; margin-top: 2px; color: #A9B6D2; font-size: 11.5px; line-height: 1.5; }

        .team-block { margin-top: 38px; }
        .team-head { margin-bottom: 18px; }
        .team-head h2 { font-size: 23px; }
        .team-head p { margin-top: 7px; color: var(--muted); font-size: 13.5px; line-height: 1.65; max-width: 680px; }

        .leader-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 16px; }
        .leader-card {
            grid-column: span 2;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 28px 56px -50px rgba(9, 20, 45, 0.55);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .leader-card:nth-child(4) { grid-column: 2 / span 2; }
        .leader-card:nth-child(5) { grid-column: 4 / span 2; }
        .leader-card:hover { transform: translateY(-3px); box-shadow: 0 34px 62px -44px rgba(9, 20, 45, 0.55); }
        .leader-photo { aspect-ratio: 1 / 1; overflow: hidden; background: #0B1735; }
        .leader-photo img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center top; }
        .leader-body { padding: 18px 20px 22px; }
        .leader-body h3 { font-size: 16.5px; }
        .leader-position { margin-top: 5px; color: var(--blue-600); font-size: 11.5px; font-weight: 700; line-height: 1.5; }
        .leader-bio { margin-top: 8px; color: var(--muted); font-size: 12.5px; line-height: 1.65; }

        .dept-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .dept-card { padding: 24px; border: 1px solid var(--line); border-radius: 18px; background: #fff; box-shadow: 0 28px 56px -50px rgba(9, 20, 45, 0.55); }
        .dept-head { display: flex; align-items: center; gap: 12px; }
        .dept-icon { width: 40px; height: 40px; flex-shrink: 0; display: grid; place-items: center; border-radius: 11px; background: var(--blue-soft); border: 1px solid #DCE5F8; color: var(--blue-600); }
        .dept-icon svg { width: 20px; height: 20px; }
        .dept-card h3 { font-size: 16.5px; }
        .dept-card > p { margin-top: 10px; color: var(--muted); font-size: 12.5px; line-height: 1.65; }
        .dept-list { display: grid; gap: 8px; margin: 16px 0 0; padding: 0; list-style: none; }
        .dept-list li {
            position: relative;
            padding: 9px 12px 9px 30px;
            border-radius: 9px;
            background: #F7F9FE;
            border: 1px solid #E8EDF6;
            color: #33415C;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.45;
        }
        .dept-list li::before {
            content: '';
            position: absolute;
            left: 12px;
            top: 50%;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--gold);
            transform: translateY(-50%);
        }

        .team-note {
            margin-top: 18px;
            padding: 20px 22px;
            border-radius: 14px;
            border: 1px dashed #C9D6EE;
            background: #F8FAFF;
            color: #33415C;
            font-size: 13px;
            line-height: 1.7;
        }
        .team-note strong { color: var(--ink); }

        @media (max-width: 900px) {
            .team-intro { grid-template-columns: minmax(0, 1fr); gap: 26px; }
            .leader-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .leader-card,
            .leader-card:nth-child(4),
            .leader-card:nth-child(5) { grid-column: auto; }
            .dept-grid { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 600px) {
            .team-intro { padding: 24px; }
            .leader-grid { grid-template-columns: minmax(0, 1fr); }
            .leader-photo { aspect-ratio: 4 / 3; }
            .dept-card { padding: 20px; }
        }
    </style>

    <section class="team-intro">
        <div class="team-intro-copy">
            <span class="team-kicker">Who We Are</span>
            <h2>Education, Technology and Operations</h2>
            <p>CalMathics combines these three areas to improve calculator confidence for WASSCE students.</p>
            <span class="team-motto"><span class="dot"></span> Learn Smarter, Not Harder</span>
        </div>

        <div class="team-pillars">
            <div class="team-pillar">
                <span class="team-pillar-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z"></path><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                </span>
                <div><strong>Education</strong><span>Curriculum, textbooks and teacher training.</span></div>
            </div>
            <div class="team-pillar">
                <span class="team-pillar-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"></rect><path d="M8 22h8M12 18v4M7 9l3 3-3 3M13 15h4"></path></svg>
                </span>
                <div><strong>Technology</strong><span>Platform, AI and learning games.</span></div>
            </div>
            <div class="team-pillar">
                <span class="team-pillar-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 4l9 5.5V20l-9-5-9 5z"></path><path d="M12 9v6"></path></svg>
                </span>
                <div><strong>Operations</strong><span>Finance, logistics and school partnerships.</span></div>
            </div>
        </div>
    </section>

    <section class="team-block" aria-labelledby="team-heading">
        <div class="team-head">
            <h2 id="team-heading">Meet the Team</h2>
        </div>

        <div class="leader-grid">
            <article class="leader-card">
                <div class="leader-photo">
                    <img src="{{ asset('images/michael_akpabil.jpeg') }}" alt="Michael Akpabil, Founder and Chief Executive" loading="lazy">
                </div>
                <div class="leader-body">
                    <h3>Michael Akpabil</h3>
                    <p class="leader-position">Founder and Chief Executive Officer</p>
                    <p class="leader-bio">Leads strategy, school relationships and the product roadmap.</p>
                </div>
            </article>

            <article class="leader-card">
                <div class="leader-photo">
                    <img src="{{ asset('images/emmanuel_akanko.jpeg') }}" alt="Akanko Emmanuel, Board Chairman" loading="lazy">
                </div>
                <div class="leader-body">
                    <h3>Akanko Emmanuel</h3>
                    <p class="leader-position">Board Member</p>
                    <p class="leader-bio">Member of the board of directors that guides governance, accountability and long-term growth.</p>
                </div>
            </article>

            <article class="leader-card">
                <div class="leader-photo">
                    <img src="{{ asset('images/wilfred_wubonto.jpeg') }}" alt="Wilfred Wubonto, Head of Technology and AI" loading="lazy">
                </div>
                <div class="leader-body">
                    <h3>Wilfred Wubonto</h3>
                    <p class="leader-position">Head of Technology &amp; AI</p>
                    <p class="leader-bio">Leads the dashboard, learning games, CalMathics AI and QR code access.</p>
                </div>
            </article>

            <article class="leader-card">
                <div class="leader-photo">
                    <img src="{{ asset('images/victoria_tiffereh.jpeg') }}" alt="Victoria Tiffereh, Head of Curriculum and Learning" loading="lazy">
                </div>
                <div class="leader-body">
                    <h3>Victoria Tiffereh</h3>
                    <p class="leader-position">Head of Curriculum and Learning</p>
                    <p class="leader-bio">Leads curriculum, the calculator textbook and teacher training.</p>
                </div>
            </article>

            <article class="leader-card">
                <div class="leader-photo">
                    <img src="{{ asset('images/team/yaovi.jpg') }}" alt="Yaovi Agbegnigan, International Relations and Institutional Correspondence Officer" loading="lazy">
                </div>
                <div class="leader-body">
                    <h3>Yaovi Agbegnigan</h3>
                    <p class="leader-position">International Relations &amp; Institutional Correspondence Officer</p>
                    <p class="leader-bio">Manages international partnerships, institutional correspondence and external relations.</p>
                </div>
            </article>
        </div>
    </section>

</x-site-page>
