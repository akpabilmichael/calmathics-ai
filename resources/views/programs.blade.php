<x-site-page
    eyebrow="For schools and teachers"
    title="Programmes that change how mathematics is taught"
    description="Two CalMathics programmes for schools: TiME for teacher capacity building, and CONTROL + SHIFT for JHS computational thinking and STEM foundations."
    :keywords="['TiME teacher workshop', 'CONTROL + SHIFT Ghana', 'teacher training Ghana', 'JHS computational thinking', 'GES curriculum programmes']"
>
    <style>
        .prog-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .prog-card {
            display: flex; flex-direction: column;
            padding: 26px; border-radius: 18px;
            border: 1px solid var(--line); background: #fff;
            box-shadow: 0 28px 56px -48px rgba(9, 20, 45, 0.6);
        }
        .prog-card--dark { color: #fff; background: linear-gradient(155deg, var(--navy-900), #12234A); border-color: rgba(255, 255, 255, 0.1); }
        .prog-tag { display: inline-flex; align-items: center; gap: 7px; align-self: flex-start; padding: 5px 11px; border-radius: 999px; background: var(--blue-soft); border: 1px solid #DCE5F8; color: var(--blue-600); font-size: 10.5px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        .prog-card--dark .prog-tag { background: rgba(212, 167, 44, 0.16); border-color: rgba(212, 167, 44, 0.35); color: var(--gold-bright); }
        .prog-card h2 { margin-top: 14px; font-size: 24px; }
        .prog-sub { margin-top: 6px; color: var(--muted); font-size: 13px; font-weight: 600; }
        .prog-card--dark .prog-sub { color: #A9B6D2; }
        .prog-card > p { margin-top: 12px; color: #33415C; font-size: 14px; line-height: 1.75; }
        .prog-card--dark > p { color: #B6C2DA; }
        .prog-section { margin-top: 20px; }
        .prog-section h3 { font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); font-family: 'Inter', sans-serif; }
        .prog-card--dark .prog-section h3 { color: #8FA0C2; }
        .prog-list { margin: 10px 0 0; padding: 0; list-style: none; display: grid; gap: 8px; }
        .prog-list li { position: relative; padding-left: 20px; color: #33415C; font-size: 13.5px; line-height: 1.6; }
        .prog-card--dark .prog-list li { color: #C4D0E8; }
        .prog-list li::before { content: ''; position: absolute; left: 0; top: 7px; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }
        .prog-motto { margin-top: 20px; padding: 12px 14px; border-radius: 10px; background: #F8FAFF; border: 1px dashed #C9D6EE; color: var(--blue-600); font-size: 12.5px; font-weight: 700; }
        .prog-card--dark .prog-motto { background: rgba(255, 255, 255, 0.06); border-color: rgba(255, 255, 255, 0.16); color: var(--gold-bright); }
        .prog-portal-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 16px; padding: 13px 18px; border-radius: 10px;
            background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05;
            font-size: 13.5px; font-weight: 800; letter-spacing: 0.01em;
            box-shadow: 0 16px 30px -18px rgba(212, 167, 44, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .prog-portal-btn:hover { transform: translateY(-2px); box-shadow: 0 20px 34px -18px rgba(212, 167, 44, 1); }

        .prog-cta {
            margin-top: 20px; padding: 28px;
            border-radius: 18px; color: #fff;
            background:
                radial-gradient(600px 260px at 90% 0%, rgba(212, 167, 44, 0.22), transparent 60%),
                linear-gradient(150deg, #0B1735, #12234A);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex; align-items: center; justify-content: space-between; gap: 22px; flex-wrap: wrap;
        }
        .prog-cta h2 { font-size: 22px; }
        .prog-cta p { margin-top: 7px; color: #A9B6D2; font-size: 13.5px; max-width: 560px; }
        .prog-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .prog-actions a { padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 700; }
        .prog-wa { background: #1FA855; color: #fff; }
        .prog-gold { background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; }

        @media (max-width: 860px) {
            .prog-grid { grid-template-columns: minmax(0, 1fr); }
        }
    </style>

    <div class="prog-grid">
        <article class="prog-card">
            <span class="prog-tag">Teacher programme</span>
            <h2>TiME</h2>
            <p class="prog-sub">Technology-Integrated Mathematics Education</p>
            <p>
                TiME is CalMathics' teacher training programme for scientific calculator use. It builds teacher
                capacity on the 991ES Plus for WASSCE mathematics and onboards teachers onto CalMathics AI so
                they can support students with confidence.
            </p>

            <div class="prog-section">
                <h3>Programme objectives</h3>
                <ul class="prog-list">
                    <li>Train teachers in effective scientific calculator use for WASSCE mathematics</li>
                    <li>Onboard teachers onto CalMathics AI and its classroom applications</li>
                    <li>Integrate technology meaningfully into mathematics instruction</li>
                    <li>Promote learner-centred approaches using the CalMathics toolkit</li>
                </ul>
            </div>

            <div class="prog-section">
                <h3>What we offer</h3>
                <ul class="prog-list">
                    <li>Hands-on scientific calculator training sessions</li>
                    <li>Practical demonstrations on the 991ES Plus scientific calculator</li>
                    <li>CalMathics AI onboarding for teachers and departments</li>
                    <li>Curriculum-aligned resources and teaching materials</li>
                </ul>
            </div>

            <div class="prog-motto">Training teachers on the scientific calculator and CalMathics AI.</div>

            <a href="{{ route('time.landing') }}" class="prog-portal-btn">
                Open the TiME teacher assessment portal
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                </svg>
            </a>
        </article>

        <article class="prog-card prog-card--dark">
            <span class="prog-tag">JHS programme</span>
            <h2>CONTROL + SHIFT</h2>
            <p class="prog-sub">STEM foundations and responsible AI use for JHS students</p>
            <p>
                CONTROL + SHIFT builds a STEM foundation for Junior High School students and teaches them to use
                artificial intelligence responsibly — developing computational thinking, problem solving and a
                healthy understanding of AI from an early age.
            </p>

            <div class="prog-section">
                <h3>Programme focus</h3>
                <ul class="prog-list">
                    <li>Building STEM foundations through logical reasoning and algorithmic thinking</li>
                    <li>Teaching responsible and safe use of artificial intelligence</li>
                    <li>Introducing computational approaches to mathematics</li>
                    <li>Preparing learners for future careers in STEM and AI</li>
                </ul>
            </div>

            <div class="prog-section">
                <h3>Key components</h3>
                <ul class="prog-list">
                    <li>Interactive coding and computational thinking activities</li>
                    <li>Lessons on responsible AI use and digital citizenship</li>
                    <li>Mathematics challenges with real-world applications</li>
                    <li>Hands-on STEM projects that bridge mathematics and technology</li>
                </ul>
            </div>

            <div class="prog-motto">Ctrl + Shift = STEM-ready students who use AI responsibly.</div>
        </article>
    </div>

    <div class="prog-cta">
        <div>
            <h2>Bring a programme to your school</h2>
            <p>Tell us your class levels and what you want to achieve. We will shape TiME or CONTROL + SHIFT around your department.</p>
        </div>
        <div class="prog-actions">
            <a class="prog-wa" href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20would%20like%20to%20bring%20a%20programme%20to%20my%20school." target="_blank" rel="noopener">WhatsApp +233 556 391176</a>
            <a class="prog-gold" href="{{ route('bulk-orders') }}">School &amp; bulk orders</a>
        </div>
    </div>
</x-site-page>
