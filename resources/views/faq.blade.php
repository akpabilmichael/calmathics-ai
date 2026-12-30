<x-site-page
    eyebrow="Help centre"
    title="Frequently asked questions"
    description="Everything students, parents, teachers and schools ask about CalMathics, the toolkit, CalMathics AI and the games."
    :keywords="['CalMathics FAQ', 'WASSCE calculator questions', 'CalMathics AI help', 'buy CalMathics toolkit']"
>
    <style>
        .faq-layout { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 24px; align-items: start; }
        .faq-main { padding: 28px; }
        .faq-group + .faq-group { margin-top: 30px; }
        .faq-group h2 { font-size: 19px; margin-bottom: 6px; }
        .faq-group > p { color: var(--muted); font-size: 13.5px; margin-bottom: 14px; }
        .faq-item { border: 1px solid var(--line); border-radius: 12px; background: #fff; overflow: hidden; }
        .faq-item + .faq-item { margin-top: 10px; }
        .faq-item summary {
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            padding: 15px 17px; cursor: pointer; list-style: none;
            font-size: 14px; font-weight: 700; color: var(--ink);
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after {
            content: '+'; flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%;
            display: grid; place-items: center;
            background: var(--blue-soft); color: var(--blue-600); font-size: 15px; font-weight: 700;
            transition: transform 0.2s ease;
        }
        .faq-item[open] summary::after { content: '−'; }
        .faq-item[open] summary { background: #F8FAFF; }
        .faq-answer { padding: 0 17px 16px; color: #33415C; font-size: 13.5px; line-height: 1.75; }
        .faq-answer a { color: var(--blue-600); font-weight: 600; text-decoration: underline; }
        .faq-answer ul { margin: 8px 0 0; padding-left: 18px; }

        .faq-side { display: grid; gap: 14px; position: sticky; top: 88px; }
        .side-card { padding: 20px; border-radius: 16px; border: 1px solid var(--line); background: #fff; box-shadow: 0 24px 50px -44px rgba(9, 20, 45, 0.6); }
        .side-card h3 { font-size: 15px; }
        .side-card p { margin-top: 7px; color: var(--muted); font-size: 13px; line-height: 1.65; }
        .side-card .btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 11px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; }
        .btn-wa { background: #1FA855; color: #fff; }
        .btn-wa:hover { transform: translateY(-1px); }
        .btn-blue { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; }
        .side-dark { background: linear-gradient(160deg, var(--navy-900), #12234A); border-color: rgba(255, 255, 255, 0.1); color: #fff; }
        .side-dark h3 { color: #fff; }
        .side-dark p { color: #A9B6D2; }
        .side-dark a { color: var(--gold-bright); font-weight: 700; font-size: 13px; display: inline-block; margin-top: 12px; }

        @media (max-width: 900px) {
            .faq-layout { grid-template-columns: minmax(0, 1fr); }
            .faq-side { position: static; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        }
        @media (max-width: 560px) {
            .faq-main { padding: 20px; }
        }
    </style>

    <div class="faq-layout">
        <div class="faq-main card">
            <div class="faq-group">
                <h2>Getting started</h2>
                <p>The basics of creating an account and opening the platform.</p>

                <details class="faq-item" open>
                    <summary>How do I create a CalMathics account?</summary>
                    <div class="faq-answer">
                        Tap <strong>Start free</strong>, enter your name, country and phone number. You receive a
                        single 6-digit code to confirm the number. That is the only code you will ever need —
                        after registration your phone number is linked to your account.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Do I need an email address?</summary>
                    <div class="faq-answer">
                        No. CalMathics is built for students, so registration and login use only a phone number.
                        Staff and administrators use a separate email login at the staff portal.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Why do I not receive an OTP after the first time?</summary>
                    <div class="faq-answer">
                        Because registration is a one-time process. Once your number is verified, the system
                        recognises it and signs you in directly. If a number is not registered, you are sent to
                        registration instead.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Can I use CalMathics on a phone?</summary>
                    <div class="faq-answer">
                        Yes. Every page, game and the AI tutor is designed for phones first, then tablets and
                        desktops. Nothing needs to be installed.
                    </div>
                </details>
            </div>

            <div class="faq-group">
                <h2>The Toolkit and the QR Code</h2>
                <p>What you buy and what the QR code unlocks.</p>

                <details class="faq-item">
                    <summary>What exactly am I buying?</summary>
                    <div class="faq-answer">
                        You buy the <strong>CalMathics toolkit</strong>: a 991ES Plus scientific calculator, a
                        WASSCE-aligned calculator textbook, a protective bag, and a QR code pasted on the back of
                        the calculator. CalMathics AI and the WASSCE quiz games are included.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Where is the QR code?</summary>
                    <div class="faq-answer">
                        The QR code is pasted on the back of the calculator. Open your phone camera, point it at
                        the code and tap the link that appears.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Is the digital access really free?</summary>
                    <div class="faq-answer">
                        Yes. CalMathics AI and the quiz games are free for toolkit owners. There is no
                        subscription to unlock them.
                    </div>
                </details>
            </div>

            <div class="faq-group">
                <h2>CalMathics AI</h2>
                <p>How the tutor reads questions and teaches the calculator.</p>

                <details class="faq-item">
                    <summary>Can the AI read a photo of my question?</summary>
                    <div class="faq-answer">
                        Yes. Tap the camera button in the chat, photograph the question from your textbook or past
                        paper, and CalMathics AI will read it, restate it briefly and give the step-by-step
                        991ES Plus procedure.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Who is Sir Akpa?</summary>
                    <div class="faq-answer">
                        Sir Akpa is the tutor persona you talk to inside the CalMathics AI chat. The product
                        itself is called <strong>CalMathics AI</strong>.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Will it show me the actual calculator keys?</summary>
                    <div class="faq-answer">
                        Yes. Procedures use the real key images from the 991ES Plus layout, so you can see
                        exactly which button to press and in what order.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Does it answer non-calculator questions?</summary>
                    <div class="faq-answer">
                        CalMathics AI is deliberately focused. It answers mathematics and calculator questions
                        by explaining how to solve them on the 991ES Plus. It politely declines unrelated topics.
                    </div>
                </details>
            </div>

            <div class="faq-group">
                <h2>Games and challenges</h2>
                <p>Five WASSCE-aligned games, all free with your account.</p>

                <details class="faq-item">
                    <summary>Which games are available?</summary>
                    <div class="faq-answer">
                        <ul>
                            <li><strong>The Calculator Keyboard</strong> — learn key functions, key combinations and keyboard colour meanings.</li>
                            <li><strong>Calculator Detective</strong> — spot the calculator mistake.</li>
                            <li><strong>Chief Examiner</strong> — judge solutions and award marks.</li>
                            <li><strong>Find the Key</strong> — work backwards from an answer to the keystrokes.</li>
                            <li><strong>Calculator Race</strong> — beat the clock through calculator operations.</li>
                        </ul>
                    </div>
                </details>

                <details class="faq-item">
                    <summary>How many questions are in a game?</summary>
                    <div class="faq-answer">
                        Each game session has 10 questions. The answer and explanation for the 10th question stay
                        on screen — you choose when to reveal your final score.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Can I challenge a friend?</summary>
                    <div class="faq-answer">
                        Yes. At the end of a game use <strong>Challenge a Friend</strong> or
                        <strong>Copy Challenge Link</strong> to share a link over WhatsApp or any other app.
                    </div>
                </details>
            </div>

            <div class="faq-group">
                <h2>Peer Learning</h2>
                <p>Free academic peer mentoring for SHS students across Ghana.</p>

                <details class="faq-item">
                    <summary>What is Peer Learning?</summary>
                    <div class="faq-answer">
                        Peer Learning is CalMathics' free academic peer mentoring programme for Senior High School
                        students. You can ask and answer questions in the public discussions, find a mentor in a
                        subject you find difficult, or apply to mentor another student in a subject you are strong in.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>How do I join Peer Learning?</summary>
                    <div class="faq-answer">
                        Use your existing CalMathics account and complete a short academic profile — your school,
                        level and the subjects you want to learn or support. It is free and does not require a
                        Toolkit purchase.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Can I become a mentor?</summary>
                    <div class="faq-answer">
                        Yes. Any student (and teacher) can apply from the <strong>Be a Mentor</strong> tab, choose up
                        to three subjects and set your availability. CalMathics reviews each application and a
                        subject assessment before approving mentor status.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>Is Peer Learning safe?</summary>
                    <div class="faq-answer">
                        Yes. Communication stays inside CalMathics, phone numbers and contact details are blocked,
                        under-18s need guardian consent, and every student can report or block another student.
                        CalMathics moderates reports and mentor approvals.
                    </div>
                </details>
            </div>

            <div class="faq-group">
                <h2>Orders and support</h2>
                <p>Buying a toolkit and reaching a human.</p>

                <details class="faq-item">
                    <summary>How do I order a toolkit?</summary>
                    <div class="faq-answer">
                        Use the <a href="{{ route('checkout') }}">checkout page</a>. For school or departmental
                        orders, use the <a href="{{ route('bulk-orders') }}">bulk orders page</a>.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>How do I contact CalMathics?</summary>
                    <div class="faq-answer">
                        The fastest way is WhatsApp on
                        <a href="https://wa.me/233556391176" target="_blank" rel="noopener">+233 556 391176</a>.
                        We reply to students, parents, teachers and schools from the same number.
                    </div>
                </details>
            </div>
        </div>

        <aside class="faq-side">
            <div class="side-card">
                <h3>Still stuck?</h3>
                <p>Send us a message on WhatsApp and a human will help you.</p>
                <a class="btn btn-wa" href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20need%20help." target="_blank" rel="noopener">Chat on WhatsApp</a>
            </div>

            <div class="side-card side-dark">
                <h3>Try CalMathics AI</h3>
                <p>Type a question or send a photo and get the exact keys to press.</p>
                <a href="{{ url('/ai-tutor') }}">Open CalMathics AI &rarr;</a>
            </div>

            <div class="side-card">
                <h3>Policies</h3>
                <p>Read how we handle your data and the rules for using CalMathics.</p>
                <a class="btn btn-blue" href="{{ route('legal.privacy') }}">Privacy policy</a>
                <a class="btn btn-blue" href="{{ route('legal.terms') }}" style="background:#fff;color:var(--blue-600);border:1px solid #C9D6EE;">Terms of use</a>
            </div>
        </aside>
    </div>
</x-site-page>
