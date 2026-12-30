<x-site-page
    eyebrow="Legal"
    title="Cookie policy"
    description="How CalMathics uses essential cookies and how you control optional analytics, marketing and media cookies. Last updated {{ date('F Y') }}."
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
        .cookie-table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 13px; }
        .cookie-table th, .cookie-table td { padding: 10px 12px; border: 1px solid var(--line); text-align: left; vertical-align: top; }
        .cookie-table th { background: #F8FAFF; color: var(--ink); font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.05em; }
        .cookie-table code { font-size: 11.5px; }
        .cookie-settings-row { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 22px; }
        .cookie-settings-btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 11px 18px; border: 0; border-radius: 9px;
            background: linear-gradient(135deg, #6D8FE8, #4567B7); color: #fff;
            font: inherit; font-size: 13px; font-weight: 700; cursor: pointer;
            box-shadow: 0 14px 28px -16px rgba(69, 103, 183, 0.95);
        }
        .cookie-settings-btn:hover { transform: translateY(-1px); }
        @media (max-width: 700px) {
            .legal-card { padding: 22px; }
            .legal-toc ol { columns: 1; }
            .cookie-table { display: block; overflow-x: auto; }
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
                    <li><a href="#what-are-cookies">What cookies are</a></li>
                    <li><a href="#our-approach">Our approach</a></li>
                    <li><a href="#essential">Essential cookies</a></li>
                    <li><a href="#optional">Optional cookies</a></li>
                    <li><a href="#consent">Your consent choices</a></li>
                    <li><a href="#browser">Browser controls</a></li>
                    <li><a href="#third-party">Third-party media</a></li>
                    <li><a href="#changes">Changes and contact</a></li>
                </ol>
            </div>

            <h2 id="what-are-cookies">1. What cookies are</h2>
            <p>
                Cookies are small text files stored on your device when you use a website. They help a site
                remember your session, protect forms, keep you signed in and understand how the site is used.
                Similar technologies include local storage, pixels and embedded media players.
            </p>

            <h2 id="our-approach">2. Our approach</h2>
            <p>
                CalMathics uses <strong>essential cookies</strong> to operate the platform. These cannot be
                switched off through our cookie banner because the site cannot work securely without them.
            </p>
            <p>
                Optional <strong>analytics</strong>, <strong>marketing</strong> and <strong>media</strong>
                cookies are only used when you allow them. If you reject them, the core learning experience
                still works.
            </p>

            <h2 id="essential">3. Essential cookies</h2>
            <p>These cookies are always active because they are needed for security and core functionality.</p>

            <table class="cookie-table">
                <thead>
                    <tr>
                        <th>Cookie</th>
                        <th>Purpose</th>
                        <th>Duration</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>session cookie</code></td>
                        <td>Keeps you signed in and remembers your session state.</td>
                        <td>Session / up to 2 hours</td>
                        <td>Essential</td>
                    </tr>
                    <tr>
                        <td><code>XSRF-TOKEN</code></td>
                        <td>Protects forms against cross-site request forgery.</td>
                        <td>Session</td>
                        <td>Essential</td>
                    </tr>
                    <tr>
                        <td><code>remember_web_*</code></td>
                        <td>Keeps you signed in when you choose “Keep me signed in”.</td>
                        <td>Up to 5 years</td>
                        <td>Essential / preference</td>
                    </tr>
                    <tr>
                        <td><code>calmathics_cookie_consent</code></td>
                        <td>Remembers your cookie choices so we do not ask every visit.</td>
                        <td>12 months</td>
                        <td>Essential / preference</td>
                    </tr>
                </tbody>
            </table>

            <h2 id="optional">4. Optional cookies</h2>
            <p>These are off unless you allow them from the cookie banner or “Cookie settings”.</p>

            <table class="cookie-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>What it would be used for</th>
                        <th>Examples</th>
                        <th>Default</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Analytics</td>
                        <td>Understanding which lessons, games and pages are useful, and improving the platform.</td>
                        <td>Google Analytics or a privacy-friendly analytics tool</td>
                        <td>Off</td>
                    </tr>
                    <tr>
                        <td>Marketing</td>
                        <td>Measuring campaigns, advertising and retargeting where permitted.</td>
                        <td>Meta Pixel, campaign measurement tags</td>
                        <td>Off</td>
                    </tr>
                    <tr>
                        <td>Media and tutorials</td>
                        <td>Loading embedded tutorial videos and other media players.</td>
                        <td>YouTube, Vimeo or similar embeds</td>
                        <td>Off</td>
                    </tr>
                </tbody>
            </table>

            <h2 id="consent">5. Your consent choices</h2>
            <p>
                When you first visit CalMathics, you can accept all optional cookies, reject them, or choose
                categories individually. You can change your choice at any time using the
                <strong>Cookie settings</strong> button below or the link in the site footer.
            </p>
            <p>
                Rejecting optional cookies does not block sign-in, games, CalMathics AI or the core toolkit pages.
                It only prevents optional analytics, marketing and media features from loading.
            </p>

            <div class="cookie-settings-row">
                <button type="button" class="cookie-settings-btn" data-cookie-settings>Cookie settings</button>
                <a href="{{ route('legal.privacy') }}">Read the privacy policy</a>
            </div>

            <h2 id="browser">6. Browser controls</h2>
            <p>
                You can also block or delete cookies through your browser settings. If you block essential
                cookies, you may not be able to sign in or use forms securely. Browser controls vary by device
                and browser.
            </p>

            <h2 id="third-party">7. Third-party media</h2>
            <p>
                Tutorial videos may be hosted by third parties such as YouTube or Vimeo. When a video is loaded,
                the provider may set its own cookies or collect technical information. We will ask for your
                media-cookie permission before loading optional embedded players where required.
            </p>

            <h2 id="changes">8. Changes and contact</h2>
            <p>
                We will update this page when we add new cookie categories, analytics tools or video providers.
                For questions about cookies or privacy, contact CalMathics through the WhatsApp link on the site
                or use the contact details in the privacy policy.
            </p>

            <div class="legal-note">
                This cookie policy is general product information, not legal advice. If you serve visitors in
                multiple countries, have the wording reviewed against the privacy rules that apply to you.
            </div>
        </article>
    </div>
</x-site-page>
