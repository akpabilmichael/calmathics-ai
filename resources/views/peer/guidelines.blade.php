<x-peer-public-layout
    title="Safety, Conduct and Privacy"
    description="How CalMathics Peer Learning protects students, moderates communication and handles reports, consent and personal information."
    active="guidelines"
>
    @push('styles')
        <style>
            .guide-hero {
                padding: 46px 0 40px;
                background:
                    radial-gradient(640px 320px at 88% 0%, rgba(69, 103, 183, 0.42), transparent 64%),
                    linear-gradient(180deg, #060D20, #0A1530);
                color: #fff;
            }
            .guide-hero h1 { font-size: clamp(30px, 4vw, 44px); }
            .guide-hero p { margin-top: 12px; max-width: 720px; color: #A9B6D2; font-size: 15px; line-height: 1.75; }
            .guide-layout { display: grid; grid-template-columns: 240px minmax(0, 1fr); gap: 28px; align-items: start; }
            .guide-toc {
                position: sticky; top: 96px; padding: 18px; border-radius: 16px;
                background: #fff; border: 1px solid var(--line);
                box-shadow: 0 24px 50px -46px rgba(9, 20, 45, 0.6);
            }
            .guide-toc h2 { font-family: 'Inter', sans-serif; font-size: 10.5px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); }
            .guide-toc a { display: block; margin-top: 8px; color: var(--blue-600); font-size: 12.5px; font-weight: 600; }
            .guide-toc a:hover { color: var(--blue); text-decoration: underline; }
            .guide-card { padding: 28px; }
            .guide-card section + section { margin-top: 30px; padding-top: 26px; border-top: 1px solid var(--line); }
            .guide-card h2 { font-size: 21px; scroll-margin-top: 100px; }
            .guide-card h3 { font-size: 15.5px; margin-top: 20px; }
            .guide-callout {
                margin-top: 14px; padding: 14px 16px; border-radius: 12px;
                background: var(--blue-soft); border: 1px solid #DCE6FB;
                color: #2C4472; font-size: 13px; line-height: 1.7;
            }
            .guide-callout--gold { background: #FFF9E8; border-color: #F3E3B4; color: #6B4A08; }
            .guide-callout strong { color: inherit; }
            .guide-list { margin: 10px 0 0; padding-left: 20px; color: #33415C; font-size: 14px; line-height: 1.8; }
            .guide-list li { margin-top: 6px; }
            .guide-meta { margin-top: 16px; color: var(--muted); font-size: 12px; }
            @media (max-width: 900px) {
                .guide-layout { grid-template-columns: minmax(0, 1fr); }
                .guide-toc { position: static; }
            }
            @media (max-width: 700px) {
                .guide-hero { padding: 34px 0 30px; }
                .guide-card { padding: 20px; }
            }
        </style>
    @endpush

    <section class="guide-hero">
        <div class="pl-shell">
            <span class="pl-hero-badge" style="display:inline-flex;align-items:center;gap:8px;padding:7px 13px;border-radius:999px;border:1px solid rgba(255,255,255,0.16);background:rgba(255,255,255,0.06);color:#C9D6F0;font-size:10.5px;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;">
                <span class="dot" style="width:7px;height:7px;border-radius:50%;background:var(--gold-bright);"></span>
                Safeguarding and conduct
            </span>
            <h1>Safety, Conduct and Privacy</h1>
            <p>
                Peer Learning is a place to learn and help others. These rules protect every student,
                especially minors, and explain what CalMathics does when something goes wrong.
            </p>
        </div>
    </section>

    <section class="pl-section">
        <div class="pl-shell guide-layout">
            <nav class="guide-toc" aria-label="On this page">
                <h2>On this page</h2>
                <a href="#who">Who can join</a>
                <a href="#conduct">Our conduct promise</a>
                <a href="#never">What we never ask for</a>
                <a href="#communication">How communication works</a>
                <a href="#report">Reporting and blocking</a>
                <a href="#consent">Under-18s and consent</a>
                <a href="#mentors">Mentor responsibilities</a>
                <a href="#school">School verification</a>
                <a href="#privacy">Privacy and data protection</a>
                <a href="#consequences">Consequences</a>
                <a href="#contact">Contact CalMathics</a>
            </nav>

            <article class="pl-card guide-card pl-prose">
                <section id="who">
                    <h2>1. Who can join</h2>
                    <p>
                        Peer Learning is for Senior High School students in Ghana: Pre-SHS, SHS 1, SHS 2
                        and SHS 3. It is free. You do not need to own a CalMathics Toolkit or pay a fee.
                        Students from all schools are eligible, and students from different schools and
                        regions are encouraged to connect.
                    </p>
                    <p>
                        Teachers may join voluntarily as supporters. Teacher approval from a mentor's
                        school is <strong>not</strong> a condition of participation.
                    </p>
                </section>

                <section id="conduct">
                    <h2>2. Our conduct promise</h2>
                    <p>By joining Peer Learning, you agree to:</p>
                    <ul class="guide-list">
                        <li>Treat every student with respect, patience and honesty.</li>
                        <li>Help others understand, not simply give answers to copy.</li>
                        <li>Keep discussions focused on learning and school subjects.</li>
                        <li>Protect your own privacy and the privacy of other students.</li>
                        <li>Report content or behaviour that feels unsafe or inappropriate.</li>
                        <li>Follow the instructions of CalMathics moderators and administrators.</li>
                    </ul>
                    <p>Harassment, bullying, discrimination, threats, sexual content, cheating and impersonation are not allowed.</p>
                </section>

                <section id="never">
                    <h2>3. What we never ask for</h2>
                    <div class="guide-callout guide-callout--gold">
                        <strong>CalMathics will never ask you to share your password, send money, buy a Toolkit to access Peer Learning, or move a conversation to WhatsApp, Telegram or another private app.</strong>
                    </div>
                    <p>
                        Other students should never ask for your phone number, home address, email address,
                        social media handle, bank details or personal photographs. If someone does, report it.
                        Do not share another student's information.
                    </p>
                </section>

                <section id="communication">
                    <h2>4. How communication works</h2>
                    <p>
                        Peer Learning does not provide unrestricted private messaging. Communication happens
                        inside structured mentoring sessions and public discussion threads.
                        Messages are connected to a learning activity and can be reviewed when a report is made.
                    </p>
                    <ul class="guide-list">
                        <li>Keep messages focused on the subject, topic or session.</li>
                        <li>Do not post phone numbers, email addresses, social handles or external links.</li>
                        <li>Do not arrange to meet another student privately through the platform.</li>
                        <li>Use the report button if a message or profile makes you uncomfortable.</li>
                    </ul>
                </section>

                <section id="report">
                    <h2>5. Reporting and blocking</h2>
                    <p>
                        Every student can report a profile, session, message, group post, question, answer
                        or comment. Reports are reviewed by CalMathics administrators. Urgent safety concerns
                        are prioritised.
                    </p>
                    <p>
                        You can also block another student. Blocking prevents that student from interacting
                        with you through mentoring requests and direct platform features. It does not delete
                        evidence that may be needed for a report.
                    </p>
                    <div class="guide-callout">
                        <strong>If you are in immediate danger, contact a trusted adult, your school authority or the appropriate emergency service first.</strong>
                        Then report the incident on the platform so CalMathics can act.
                    </div>
                </section>

                <section id="consent">
                    <h2>6. Under-18s and guardian consent</h2>
                    <p>
                        Students under 18 need a parent or guardian to give consent before taking part.
                        The student records the guardian's name, relationship and a contact method. Guardian
                        contact details are encrypted and are not visible to other students.
                    </p>
                    <p>
                        CalMathics may verify guardian consent where needed. Consent can be withdrawn by
                        contacting CalMathics; the student's participation will then be paused or ended.
                    </p>
                    <p>
                        The platform is designed for secondary school students. The minimum age is set by
                        CalMathics policy and may be adjusted with legal and safeguarding advice.
                    </p>
                </section>

                <section id="mentors">
                    <h2>7. Mentor responsibilities</h2>
                    <p>
                        Mentors are students with approved subject knowledge. Mentor status is a responsibility,
                        not a title. Mentors agree to:
                    </p>
                    <ul class="guide-list">
                        <li>Only mentor in subjects where CalMathics has approved them.</li>
                        <li>Prepare for sessions, keep appointments and communicate changes early.</li>
                        <li>Explain concepts patiently and encourage the mentee to think.</li>
                        <li>Never request personal contact details or move the conversation off-platform.</li>
                        <li>Report safeguarding concerns immediately.</li>
                        <li>Accept feedback and follow moderation decisions.</li>
                    </ul>
                    <p>
                        Mentor status can be suspended or revoked for safeguarding, conduct or assessment
                        reasons. Points and badges do not replace the need to act responsibly.
                    </p>
                </section>

                <section id="school">
                    <h2>8. School verification</h2>
                    <p>
                        Students choose their school from a CalMathics-managed directory. If a school is not
                        listed, the student can request that it be added. School affiliation can be verified
                        with a school document, reviewed by CalMathics. Verification is independent of any
                        teacher's participation or approval.
                    </p>
                    <p>
                        Uploaded verification documents are stored privately and are only accessible to
                        authorised CalMathics administrators.
                    </p>
                </section>

                <section id="privacy">
                    <h2>9. Privacy and data protection</h2>
                    <p>
                        CalMathics collects only the information needed to run Peer Learning: your name,
                        school, region, SHS level, programme, subjects, availability and, where required,
                        guardian consent. Your phone number is used for your CalMathics account and is not
                        shown to other students.
                    </p>
                    <p>
                        Public mentor profiles show a display name, handle, school, level, subjects,
                        availability and recognition. They do not show phone numbers, email addresses,
                        home addresses or guardian details.
                    </p>
                    <p>
                        CalMathics handles personal information in line with applicable Ghanaian data
                        protection and child protection requirements. You can ask CalMathics about your
                        information, request corrections, or withdraw from Peer Learning by contacting us.
                    </p>
                    <p>
                        Read the full <a href="{{ route('legal.privacy') }}">CalMathics privacy policy</a>
                        and <a href="{{ route('legal.terms') }}">terms of use</a>.
                    </p>
                </section>

                <section id="consequences">
                    <h2>10. Consequences and moderation</h2>
                    <p>
                        CalMathics administrators can warn, restrict, suspend or remove accounts, mentor
                        status, content or group access. Serious safeguarding concerns may be handled with
                        the relevant school, guardian or authority where the law requires it.
                    </p>
                    <p>
                        Administrative actions are recorded for oversight. Reports are handled with
                        confidentiality as far as possible, while still protecting students and meeting
                        legal obligations.
                    </p>
                    <div class="guide-callout">
                        <strong>False or malicious reports are also a conduct issue.</strong> Use reporting
                        honestly. If you are unsure, ask a trusted adult or contact CalMathics.
                    </div>
                </section>

                <section id="contact">
                    <h2>11. Contact CalMathics</h2>
                    <p>
                        For safeguarding concerns, account questions or data requests, contact CalMathics
                        through the official support channel:
                    </p>
                    <ul class="guide-list">
                        <li>WhatsApp: <a href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20need%20help%20with%20Peer%20Learning." target="_blank" rel="noopener">+233 556 391176</a></li>
                        <li>Website: <a href="{{ url('/') }}">calmathics.com</a></li>
                    </ul>
                    <p class="guide-meta">This page is part of the Peer Learning conduct and safeguarding framework. CalMathics may update it as the platform develops.</p>
                </section>
            </article>
        </div>
    </section>
</x-peer-public-layout>
