<x-site-page
    eyebrow="Legal"
    title="Terms of use"
    description="The agreement between you and CalMathics when you create an account, use the AI tutor, play the games or buy a toolkit."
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
                <span>Version 1.0</span>
                <span>Contact: +233 556 391176</span>
            </div>

            <div class="legal-toc">
                <h2>On this page</h2>
                <ol>
                    <li><a href="#agreement">The agreement</a></li>
                    <li><a href="#accounts">Your account</a></li>
                    <li><a href="#acceptable">Acceptable use</a></li>
                    <li><a href="#ai-terms">CalMathics AI</a></li>
                    <li><a href="#games">Games and challenges</a></li>
                    <li><a href="#toolkit">Toolkit orders</a></li>
                    <li><a href="#ip">Intellectual property</a></li>
                    <li><a href="#privacy-link">Privacy</a></li>
                    <li><a href="#availability">Availability</a></li>
                    <li><a href="#liability">Liability</a></li>
                    <li><a href="#termination">Ending access</a></li>
                    <li><a href="#law">Governing law</a></li>
                </ol>
            </div>

            <h2 id="agreement">1. The agreement</h2>
            <p>
                These Terms of Use are a legal agreement between you and CalMathics. By creating an account,
                ticking the agreement box at registration, using CalMathics AI, playing the games, or placing an
                order, you accept these terms. If you do not agree, please do not use the platform.
            </p>
            <p>
                If you are under 18, you confirm that a parent, guardian or teacher is aware of your use of
                CalMathics.
            </p>

            <h2 id="accounts">2. Your account</h2>
            <ul>
                <li>You must give a phone number you control. You are responsible for activity on your account.</li>
                <li>Registration is a one-time process. Once verified, your phone number identifies your account.</li>
                <li>Do not share your account or let another person use your number to access CalMathics.</li>
                <li>Tell us immediately on WhatsApp if your number changes or your account is used without your permission.</li>
                <li>One account per student. Teachers and schools may request separate accounts for classes.</li>
            </ul>

            <h2 id="acceptable">3. Acceptable use</h2>
            <p>You agree not to:</p>
            <ul>
                <li>Attempt to break, overload, scrape or reverse-engineer the platform.</li>
                <li>Use automated tools to generate questions, accounts or AI responses at scale.</li>
                <li>Upload unlawful, abusive, private or harmful images, including images of other people.</li>
                <li>Copy, resell or republish CalMathics content, questions or AI output as your own product.</li>
                <li>Use CalMathics to cheat in a live examination or to help another person cheat.</li>
                <li>Impersonate CalMathics staff or another student.</li>
            </ul>

            <h2 id="ai-terms">4. CalMathics AI</h2>
            <p>
                CalMathics AI is a study aid focused on the 991ES Plus scientific calculator. It can read typed
                questions and photos of questions and explain calculator procedures.
            </p>
            <ul>
                <li>AI answers can be incomplete or wrong. Always check the mathematics and your calculator display.</li>
                <li>Do not rely on it as a substitute for a teacher, textbook or examination rules.</li>
                <li>Do not send private documents, faces or anything you would not want processed by an AI provider.</li>
                <li>Usage is rate-limited to keep the service available to everyone.</li>
                <li>Questions outside calculator learning may be declined.</li>
            </ul>

            <h2 id="games">5. Games and challenges</h2>
            <p>
                The learning games are provided for practice. Scores, streaks and challenge links are for
                motivation and may be reset if a session is abandoned or the platform is maintained. Challenge
                links must not be used to harass or spam other people.
            </p>

            <h2 id="toolkit">6. Toolkit orders</h2>
            <ul>
                <li>Prices, delivery fees and availability are shown at checkout before you pay.</li>
                <li>You are responsible for giving a correct name, phone number and delivery address.</li>
                <li>Digital access (CalMathics AI and the games) is included with the toolkit and is not sold separately as a subscription.</li>
                <li>Faulty calculators are handled under the manufacturer's warranty; contact us on WhatsApp and we will guide you.</li>
                <li>Bulk and school orders are confirmed separately.</li>
            </ul>

            <h2 id="ip">7. Intellectual property</h2>
            <p>
                The CalMathics name, logo, interface, question sets, curriculum mapping, calculator key
                artwork and written content belong to CalMathics or its licensors. You may use them for your own
                learning. You may not copy, resell or redistribute them. You keep ownership of the photos and
                text you send, but you allow us to process them to provide the service.
            </p>

            <h2 id="privacy-link">8. Privacy</h2>
            <p>
                Our <a href="{{ route('legal.privacy') }}">Privacy Policy</a> explains what data we collect,
                including phone numbers and AI questions, and how it is handled. It forms part of these terms.
            </p>

            <h2 id="availability">9. Availability</h2>
            <p>
                We work to keep CalMathics online, but the service may be interrupted for maintenance, network
                problems, AI provider outages or events outside our control. Features may change or be withdrawn.
                We do not guarantee uninterrupted or error-free access.
            </p>

            <h2 id="liability">10. Liability</h2>
            <p>
                To the extent the law allows, CalMathics is not liable for indirect or consequential loss,
                including lost marks, lost data or lost profit arising from use of the platform or reliance on
                AI answers. Nothing in these terms limits liability that cannot legally be limited.
            </p>

            <h2 id="termination">11. Ending access</h2>
            <p>
                You may stop using CalMathics at any time and ask us to delete your account. We may suspend or
                close an account that breaks these terms, abuses the AI or games, or puts other users at risk.
            </p>

            <h2 id="law">12. Governing law</h2>
            <p>
                These terms are governed by the laws of the Republic of Ghana. Any dispute will first be raised
                with us directly so we can try to resolve it.
            </p>

            <div class="legal-note">
                By ticking the agreement box during registration you confirm that you have read and accept
                these Terms of Use and the <a href="{{ route('legal.privacy') }}">Privacy Policy</a>.
                Questions? Message <a href="https://wa.me/233556391176" target="_blank" rel="noopener">+233 556 391176</a>.
            </div>
        </article>
    </div>
</x-site-page>
