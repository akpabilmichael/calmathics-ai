<x-site-page
    eyebrow="Legal"
    title="Privacy policy"
    description="How CalMathics collects, uses and protects student information. Last updated {{ date('F Y') }}."
>
    <style>
        .legal-wrap { max-width: 860px; }
        .legal-card { padding: 34px; }
        .legal-meta {
            display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px;
            padding-bottom: 20px; border-bottom: 1px solid var(--line);
            font-size: 12px; color: var(--muted);
        }
        .legal-meta span {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 11px; border-radius: 999px; background: var(--blue-soft); border: 1px solid #DCE5F8;
            color: var(--blue-600); font-weight: 700;
        }
        .legal-toc { margin: 0 0 26px; padding: 18px 20px; border-radius: 12px; background: #F8FAFF; border: 1px solid var(--line); }
        .legal-toc h2 { font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); font-family: 'Inter', sans-serif; }
        .legal-toc ol { margin: 8px 0 0; padding-left: 18px; columns: 2; column-gap: 28px; font-size: 13px; }
        .legal-toc a { color: var(--blue-600); }
        .legal-note { margin-top: 26px; padding: 16px 18px; border-radius: 12px; background: #FFF9E8; border: 1px solid #F3E3B4; color: #6E5204; font-size: 13.5px; }
        @media (max-width: 700px) {
            .legal-card { padding: 22px; }
            .legal-toc ol { columns: 1; }
        }
    </style>

    <div class="legal-wrap">
        <article class="legal-card card prose">
            <div class="legal-meta">
                <span>Effective {{ date('j F Y') }}</span>
                <span>Applies to calmathics.com</span>
                <span>Contact: +233 556 391176</span>
            </div>

            <div class="legal-toc">
                <h2>On this page</h2>
                <ol>
                    <li><a href="#who-we-are">Who we are</a></li>
                    <li><a href="#what-we-collect">What we collect</a></li>
                    <li><a href="#phone-accounts">Phone number accounts</a></li>
                    <li><a href="#ai-data">Photos and questions sent to CalMathics AI</a></li>
                    <li><a href="#why">Why we use your information</a></li>
                    <li><a href="#sharing">Who we share it with</a></li>
                    <li><a href="#retention">How long we keep it</a></li>
                    <li><a href="#security">How we protect it</a></li>
                    <li><a href="#rights">Your rights</a></li>
                    <li><a href="#children">Students under 18</a></li>
                    <li><a href="#cookies">Cookies and sessions</a></li>
                    <li><a href="#changes">Changes to this policy</a></li>
                </ol>
            </div>

            <h2 id="who-we-are">1. Who we are</h2>
            <p>
                CalMathics is a mathematics education platform based in Ghana. We provide the CalMathics
                toolkit (a 991ES Plus scientific calculator with a QR code pasted on the back), the CalMathics AI tutor,
                and WASSCE-aligned learning games. In this policy, “CalMathics”, “we”, “us” and “our” refer to
                the CalMathics team and platform.
            </p>

            <h2 id="what-we-collect">2. What we collect</h2>
            <p>We only collect what we need to run the service:</p>
            <ul>
                <li><strong>Account details</strong> — your name, role (student or teacher), school name if you give it, country, dial code and phone number.</li>
                <li><strong>Verification data</strong> — the time your phone number was verified and the one-time codes used to verify it.</li>
                <li><strong>Learning activity</strong> — game sessions, questions served, answers, scores, progress and challenge links.</li>
                <li><strong>AI conversations</strong> — the text you type and, if you choose to send one, the photo of a question.</li>
                <li><strong>Order details</strong> — the name, phone number, email (if provided), delivery address, quantity and country given at checkout.</li>
                <li><strong>Technical data</strong> — IP address, browser user agent and basic usage logs used for security and rate limiting.</li>
            </ul>

            <h2 id="phone-accounts">3. Phone number accounts</h2>
            <p>
                CalMathics uses your phone number as your account identifier instead of an email address.
                Registration is a one-time process: after your number is verified, the system links that number
                to your account so you can sign in again without another code.
            </p>
            <p>
                Your phone number is never sold and is never displayed publicly. It is used to identify your
                account, to send verification codes when needed, and to contact you about an order if we must.
            </p>

            <h2 id="ai-data">4. Photos and questions sent to CalMathics AI</h2>
            <p>
                When you use CalMathics AI, your typed question and any photo you attach are sent to our AI
                provider so a response can be generated. Photos are used to read the question and produce the
                calculator steps. They are not used by CalMathics for advertising, and we do not build profiles
                from them.
            </p>
            <p>
                Please do not photograph faces, identity documents or anything private. Photograph only the
                mathematics question you want help with.
            </p>

            <h2 id="why">5. Why we use your information</h2>
            <ul>
                <li>To create your account and recognise you when you return.</li>
                <li>To verify your phone number and protect your account from misuse.</li>
                <li>To generate and mark game questions and keep your score and progress.</li>
                <li>To answer your questions through CalMathics AI.</li>
                <li>To process, deliver and support toolkit orders.</li>
                <li>To keep the platform secure, prevent abuse and fix faults.</li>
                <li>To meet legal and accounting obligations.</li>
            </ul>

            <h2 id="sharing">6. Who we share it with</h2>
            <p>We do not sell personal data. We share limited data with service providers who help us run CalMathics:</p>
            <ul>
                <li><strong>AI provider</strong> — receives your typed question and optional photo to generate a response.</li>
                <li><strong>SMS provider</strong> — receives your phone number to deliver verification codes.</li>
                <li><strong>Hosting and database providers</strong> — store the platform and its data securely.</li>
                <li><strong>Payment and delivery partners</strong> — receive only the details needed to take payment or deliver a toolkit.</li>
            </ul>
            <p>We may also disclose information where the law requires it, or to protect the safety and rights of our users.</p>

            <h2 id="retention">7. How long we keep it</h2>
            <p>
                Account and learning records are kept while your account is active. Verification codes expire
                within minutes. AI conversations are kept only as long as needed to provide and improve the
                service. Order records are kept for as long as accounting and warranty obligations require.
            </p>

            <h2 id="security">8. How we protect it</h2>
            <p>
                Access to personal data is restricted to the CalMathics team who need it. Verification codes are
                stored in hashed form, sessions are protected, and the platform is served over HTTPS. No system
                is perfectly secure, but we work to keep your information safe and to limit what we hold.
            </p>

            <h2 id="rights">9. Your rights</h2>
            <p>You can ask us to:</p>
            <ul>
                <li>Tell you what personal data we hold about you.</li>
                <li>Correct information that is wrong.</li>
                <li>Delete your account and associated learning data, subject to legal retention duties.</li>
                <li>Stop using your phone number for non-essential contact.</li>
            </ul>
            <p>
                Send these requests to
                <a href="https://wa.me/233556391176" target="_blank" rel="noopener">WhatsApp +233 556 391176</a>.
                We may need to confirm the phone number on the account before acting.
            </p>

            <h2 id="children">10. Students under 18</h2>
            <p>
                Many CalMathics users are secondary-school students. We collect the minimum needed to run the
                platform and do not use student data for advertising. Parents and guardians may contact us to
                review or delete a child's account.
            </p>

            <h2 id="cookies">11. Cookies and sessions</h2>
            <p>
                We use essential cookies and session storage to keep you signed in, protect forms against
                cross-site request forgery, remember your cookie choices, and remember a verification step.
                These cookies are necessary for the platform to work securely and cannot be switched off
                through our cookie banner.
            </p>
            <p>
                Optional analytics, marketing and media cookies are off by default and are used only after
                you allow them. Rejecting them does not block sign-in, games, CalMathics AI or the core
                toolkit pages. You can change your choices at any time through
                <a href="{{ route('legal.cookies') }}">our Cookie Policy</a> or the “Cookie settings” link
                in the footer.
            </p>
            <p>
                We do not use student data for behavioural advertising. Where tutorial videos or other
                third-party media are added, we will request media-cookie permission before loading
                optional embedded players where required.
            </p>

            <h2 id="changes">12. Changes to this policy</h2>
            <p>
                If this policy changes in a meaningful way we will update this page and, where appropriate,
                tell you in the product. Continued use of CalMathics after an update means you accept the
                revised policy.
            </p>

            <div class="legal-note">
                Questions about this policy? Message us on
                <a href="https://wa.me/233556391176" target="_blank" rel="noopener">WhatsApp +233 556 391176</a>.
                See also our <a href="{{ route('legal.terms') }}">Terms of Use</a>.
            </div>
        </article>
    </div>
</x-site-page>
