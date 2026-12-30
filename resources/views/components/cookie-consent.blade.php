@once
@php
    $autoShow = $autoShow ?? false;
@endphp
<style>
    .cookie-consent {
        position: fixed;
        left: 50%;
        bottom: calc(16px + env(safe-area-inset-bottom));
        transform: translateX(-50%);
        z-index: 220;
        width: calc(100% - 32px);
        max-width: 760px;
        padding: 18px;
        border: 1px solid #DCE6FB;
        border-radius: 16px;
        background: #fff;
        color: #0B1533;
        box-shadow: 0 24px 60px -24px rgba(9, 20, 45, 0.55);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .cookie-consent[hidden] { display: none; }
    .cookie-consent__head { display: flex; align-items: flex-start; gap: 10px; }
    .cookie-consent__icon {
        width: 34px; height: 34px; flex-shrink: 0; display: grid; place-items: center;
        border-radius: 10px; background: #EEF3FF; color: #34549E; font-size: 17px;
    }
    .cookie-consent h2 { margin: 0; font-family: 'Sora', 'Inter', sans-serif; font-size: 16px; letter-spacing: -0.02em; }
    .cookie-consent p { margin: 5px 0 0; color: #5D6B8A; font-size: 12.5px; line-height: 1.6; }
    .cookie-consent a { color: #34549E; font-weight: 700; text-decoration: underline; }
    .cookie-consent__actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
    .cookie-consent__btn {
        border: 1px solid #CFD8E8; border-radius: 9px; padding: 9px 13px;
        background: #fff; color: #34549E; font: inherit; font-size: 12px; font-weight: 700;
        cursor: pointer; transition: background 0.2s ease, border-color 0.2s ease;
    }
    .cookie-consent__btn:hover { background: #F4F8FF; border-color: #B9C8EA; }
    .cookie-consent__btn--primary { background: linear-gradient(135deg, #6D8FE8, #4567B7); border-color: transparent; color: #fff; }
    .cookie-consent__btn--primary:hover { background: linear-gradient(135deg, #7C9BEC, #34549E); }
    .cookie-consent__btn--ghost { border-color: transparent; background: transparent; color: #5D6B8A; }
    .cookie-consent__prefs { margin-top: 14px; padding-top: 14px; border-top: 1px solid #E3E8F1; display: grid; gap: 10px; }
    .cookie-consent__prefs[hidden] { display: none; }
    .cookie-consent__row { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
    .cookie-consent__row strong { display: block; font-size: 12.5px; }
    .cookie-consent__row span { display: block; margin-top: 2px; color: #5D6B8A; font-size: 11.5px; line-height: 1.5; }
    .cookie-consent__row input { width: 42px; height: 24px; accent-color: #4567B7; flex-shrink: 0; margin-top: 2px; }
    .cookie-consent__row input:disabled { opacity: 0.6; }
    .cookie-consent__foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-top: 14px; }
    .cookie-consent__foot small { color: #7B88A3; font-size: 11px; }
    body.cookie-consent-open .wa-float { opacity: 0; pointer-events: none; }
    @media (max-width: 560px) {
        .cookie-consent { padding: 14px; border-radius: 14px; bottom: calc(10px + env(safe-area-inset-bottom)); }
        .cookie-consent__actions .cookie-consent__btn { flex: 1 1 auto; }
        .cookie-consent__foot { align-items: flex-start; flex-direction: column; }
    }
</style>

<div class="cookie-consent" id="cookieConsent" role="dialog" aria-modal="false" aria-labelledby="cookieConsentTitle" hidden>
    <div class="cookie-consent__head">
        <span class="cookie-consent__icon" aria-hidden="true">◉</span>
        <div>
            <h2 id="cookieConsentTitle">Cookies on CalMathics</h2>
            <p>
                We use essential cookies to keep you signed in, protect forms and remember your preferences.
                Optional analytics, marketing and embedded media cookies are only used if you allow them.
                Read our <a href="{{ route('legal.cookies') }}">Cookie Policy</a>.
            </p>
        </div>
    </div>

    <div class="cookie-consent__actions" data-cookie-actions>
        <button type="button" class="cookie-consent__btn cookie-consent__btn--primary" data-cookie-action="accept">Accept all</button>
        <button type="button" class="cookie-consent__btn" data-cookie-action="reject">Reject non-essential</button>
        <button type="button" class="cookie-consent__btn cookie-consent__btn--ghost" data-cookie-action="manage">Manage preferences</button>
    </div>

    <div class="cookie-consent__prefs" data-cookie-prefs hidden>
        <div class="cookie-consent__row">
            <div>
                <strong>Strictly necessary</strong>
                <span>Sign-in, security, CSRF protection and your consent choice. Always active.</span>
            </div>
            <input type="checkbox" checked disabled aria-label="Strictly necessary cookies are always active">
        </div>
        <div class="cookie-consent__row">
            <div>
                <strong>Analytics</strong>
                <span>Helps us understand which lessons, games and pages are useful. Off unless you allow it.</span>
            </div>
            <input type="checkbox" data-cookie-category="analytics" aria-label="Allow analytics cookies">
        </div>
        <div class="cookie-consent__row">
            <div>
                <strong>Marketing</strong>
                <span>Used for advertising, retargeting and campaign measurement. Off unless you allow it.</span>
            </div>
            <input type="checkbox" data-cookie-category="marketing" aria-label="Allow marketing cookies">
        </div>
        <div class="cookie-consent__row">
            <div>
                <strong>Media and tutorials</strong>
                <span>Allows embedded YouTube, Vimeo or other media players to load. Off unless you allow it.</span>
            </div>
            <input type="checkbox" data-cookie-category="media" aria-label="Allow media and tutorial cookies">
        </div>
    </div>

    <div class="cookie-consent__foot">
        <small>You can change these choices at any time using “Cookie settings” in the footer.</small>
        <div class="cookie-consent__actions" data-cookie-save-wrap hidden>
            <button type="button" class="cookie-consent__btn cookie-consent__btn--primary" data-cookie-action="save">Save preferences</button>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict';

        var COOKIE_NAME = 'calmathics_cookie_consent';
        var COOKIE_AGE = 60 * 60 * 24 * 365;
        var banner = document.getElementById('cookieConsent');

        if (!banner) {
            return;
        }

        var actions = banner.querySelector('[data-cookie-actions]');
        var prefs = banner.querySelector('[data-cookie-prefs]');
        var saveWrap = banner.querySelector('[data-cookie-save-wrap]');
        var toggles = banner.querySelectorAll('[data-cookie-category]');

        function readConsent() {
            var match = document.cookie.match(new RegExp('(?:^|; )' + COOKIE_NAME + '=([^;]*)'));

            if (!match) {
                return null;
            }

            try {
                return JSON.parse(decodeURIComponent(match[1]));
            } catch (error) {
                return null;
            }
        }

        function writeConsent(consent) {
            var value = encodeURIComponent(JSON.stringify(consent));
            var secure = window.location.protocol === 'https:' ? '; Secure' : '';

            document.cookie = COOKIE_NAME + '=' + value + '; Path=/; Max-Age=' + COOKIE_AGE + '; SameSite=Lax' + secure;
        }

        function makeConsent(values) {
            return {
                necessary: true,
                analytics: !!values.analytics,
                marketing: !!values.marketing,
                media: !!values.media,
                updated_at: new Date().toISOString()
            };
        }

        function render(consent) {
            toggles.forEach(function (toggle) {
                toggle.checked = !!consent[toggle.getAttribute('data-cookie-category')];
            });
        }

        function show(manage) {
            var consent = readConsent();

            render(consent || makeConsent({}));
            prefs.hidden = !manage;
            saveWrap.hidden = !manage;
            actions.hidden = manage;
            banner.hidden = false;
            document.body.classList.add('cookie-consent-open');

            if (manage) {
                var firstToggle = banner.querySelector('[data-cookie-category]');

                if (firstToggle) {
                    firstToggle.focus();
                }
            }
        }

        function hide() {
            banner.hidden = true;
            document.body.classList.remove('cookie-consent-open');
        }

        function save(values) {
            var consent = makeConsent(values);

            writeConsent(consent);
            render(consent);
            hide();

            window.dispatchEvent(new CustomEvent('calmathics:consent', { detail: consent }));
        }

        banner.addEventListener('click', function (event) {
            var button = event.target.closest('[data-cookie-action]');

            if (!button) {
                return;
            }

            var action = button.getAttribute('data-cookie-action');

            if (action === 'accept') {
                save({ analytics: true, marketing: true, media: true });
            } else if (action === 'reject') {
                save({ analytics: false, marketing: false, media: false });
            } else if (action === 'manage') {
                show(true);
            } else if (action === 'save') {
                var values = {};

                toggles.forEach(function (toggle) {
                    values[toggle.getAttribute('data-cookie-category')] = toggle.checked;
                });

                save(values);
            }
        });

        document.querySelectorAll('[data-cookie-settings]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                show(true);
            });
        });

        window.CalMathicsConsent = {
            get: readConsent,
            has: function (category) {
                var consent = readConsent();

                return !!(consent && consent[category]);
            },
            open: function () {
                show(true);
            },
            save: save
        };

        if (!readConsent() && {{ $autoShow ? 'true' : 'false' }}) {
            show(false);
        }
    })();
</script>
@endonce
