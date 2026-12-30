<x-site-page
    eyebrow="About CalMathics"
    title="We teach the calculator that decides the grade."
    description="CalMathics exists because thousands of capable students lose marks to the scientific calculator, not to the mathematics. We fix that with the toolkit, an AI tutor and WASSCE-aligned practice."
    :keywords="['about CalMathics', 'CalMathics Ghana', 'mathematics education Ghana', 'WASSCE calculator training', 'GES curriculum support']"
>
    <style>
        .about-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.75fr); gap: 22px; align-items: start; }
        .about-main { padding: 30px; }
        .about-main h2 { font-size: 21px; margin-top: 26px; }
        .about-main h2:first-child { margin-top: 0; }
        .about-main p { margin-top: 10px; color: #33415C; font-size: 14.5px; line-height: 1.8; }
        .about-main ul { margin: 12px 0 0; padding-left: 18px; color: #33415C; font-size: 14.5px; line-height: 1.8; }
        .about-main li { margin-top: 6px; }

        .about-side { display: grid; gap: 14px; position: sticky; top: 88px; }
        .about-card { padding: 20px; border-radius: 16px; border: 1px solid var(--line); background: #fff; box-shadow: 0 24px 50px -44px rgba(9, 20, 45, 0.6); }
        .about-card h3 { font-size: 15px; }
        .about-card p { margin-top: 7px; color: var(--muted); font-size: 13px; line-height: 1.65; }
        .about-card a { display: inline-block; margin-top: 12px; color: var(--blue-600); font-weight: 700; font-size: 13px; }
        .about-dark { background: linear-gradient(160deg, var(--navy-900), #12234A); border-color: rgba(255, 255, 255, 0.1); color: #fff; }
        .about-dark h3 { color: #fff; }
        .about-dark p { color: #A9B6D2; }
        .about-dark a { color: var(--gold-bright); }

        .about-strip { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        .about-stat { padding: 18px; border-radius: 14px; background: #fff; border: 1px solid var(--line); }
        .about-stat strong { display: block; font-family: 'Sora', sans-serif; font-size: 22px; color: var(--ink); letter-spacing: -0.02em; }
        .about-stat span { display: block; margin-top: 3px; color: var(--muted); font-size: 12px; }

        .about-img { margin-top: 20px; border-radius: 16px; overflow: hidden; border: 1px solid var(--line); background: #fff; }
        .about-img img { display: block; width: 100%; height: auto; }

        @media (max-width: 900px) {
            .about-grid { grid-template-columns: minmax(0, 1fr); }
            .about-side { position: static; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); }
            .about-strip { grid-template-columns: minmax(0, 1fr); }
        }
    </style>

    <div class="about-strip">
        <div class="about-stat"><strong>991ES Plus</strong><span>The only calculator we teach</span></div>
        <div class="about-stat"><strong>WASSCE-aligned</strong><span>Built around the Ghanaian syllabus</span></div>
        <div class="about-stat"><strong>Free digital access</strong><span>AI and games included with the toolkit</span></div>
    </div>

    <div class="about-grid">
        <div class="about-main card">
            <h2>Why we started</h2>
            <p>
                In a WASSCE mathematics hall, the difference between a B3 and an A1 is often not understanding.
                It is a calculator left in radian mode, a missing bracket, a fraction that should have been a
                decimal, or a function the student never knew existed on the keypad.
            </p>
            <p>
                CalMathics was built around that gap. We take the 991ES Plus scientific calculator seriously:
                every key, every mode, every WASSCE-style procedure. Then we make it accessible on the phone
                students already carry.
            </p>

            <h2>What we provide</h2>
            <ul>
                <li><strong>The CalMathics toolkit</strong> — a 991ES Plus calculator with a QR code pasted on the back.</li>
                <li><strong>CalMathics AI</strong> — a tutor that reads a typed question or a photo and returns the exact calculator steps.</li>
                <li><strong>Learning games</strong> — The Calculator Keyboard, Calculator Detective, Chief Examiner, Find the Key and Calculator Race.</li>
                <li><strong>Peer Learning</strong> — free academic peer mentoring and public discussions connecting SHS students across Ghana.</li>
                <li><strong>Programmes</strong> — TiME (scientific calculator training and CalMathics AI onboarding) and CONTROL + SHIFT (STEM foundations and responsible AI use for JHS students).</li>
            </ul>

            <h2>How we teach</h2>
            <p>
                We always teach the mathematics first, then the calculator. Students should understand why a
                procedure works before they memorise where the button is. That is why every explanation names
                the topic, shows the reasoning, and then shows the keys.
            </p>
            <p>
                We deliberately avoid encouraging button-mashing. A student who understands the idea can recover
                from a wrong keystroke in the exam hall. A student who only memorised a sequence cannot.
            </p>

            <h2>Built for Ghanaian classrooms</h2>
            <p>
                The curriculum mapping, question style and marking language follow the Ghanaian mathematics
                syllabus and WASSCE conventions. The platform is designed phone-first, because that is the device
                most students actually have.
            </p>

            <div class="about-img">
                <img src="{{ asset('calmathics-toolkit-interior.png') }}" alt="Inside the CalMathics toolkit">
            </div>
        </div>

        <aside class="about-side">
            <div class="about-card">
                <h3>See the toolkit</h3>
                <p>The toolkit contents, the QR code on the back of the calculator, and ordering.</p>
                <a href="{{ route('toolkit') }}">Explore the toolkit &rarr;</a>
            </div>

            <div class="about-card about-dark">
                <h3>Talk to CalMathics AI</h3>
                <p>Send a photo of a question and see the real 991ES Plus keys it returns.</p>
                <a href="{{ url('/ai-tutor') }}">Open CalMathics AI &rarr;</a>
            </div>

            <div class="about-card">
                <h3>Join Peer Learning</h3>
                <p>Find a mentor, become a mentor or ask a question in the public discussions — free for SHS students.</p>
                <a href="{{ route('peer.landing') }}">Explore Peer Learning &rarr;</a>
            </div>

            <div class="about-card">
                <h3>Work with us</h3>
                <p>Schools, teachers and distributors can reach us directly on WhatsApp.</p>
                <a href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20would%20like%20to%20work%20with%20you." target="_blank" rel="noopener">+233 556 391176 &rarr;</a>
            </div>

            <div class="about-card">
                <h3>Meet the team</h3>
                <p>See how CalMathics is organised across learning, technology, schools and operations.</p>
                <a href="{{ route('team') }}">Our team &rarr;</a>
            </div>
        </aside>
    </div>
</x-site-page>
