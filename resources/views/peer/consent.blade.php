<x-peer-layout
    minimal
    title="Guardian consent"
    description="Peer Learning is designed for SHS students, including minors. A parent or guardian must consent before you continue."
>
    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <div class="peer-alert peer-alert--warning">
                <strong>Your participation is paused until guardian consent is recorded.</strong>
                You can still review your profile, but mentoring, groups and questions will be available after consent.
            </div>

            @if($activeConsent)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Consent on record</h2>
                            <p class="peer-card-sub">Recorded {{ $activeConsent->consented_at?->format('M j, Y') }}.</p>
                        </div>
                        <span class="peer-pill peer-pill--success">Active</span>
                    </div>
                    <div class="peer-card-body">
                        <dl class="peer-kv">
                            <div class="peer-kv-row">
                                <dt>Guardian</dt>
                                <dd>{{ $activeConsent->guardian_name }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Relationship</dt>
                                <dd>{{ $activeConsent->relationship }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Contact</dt>
                                <dd>{{ $activeConsent->maskedContact() }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Verification</dt>
                                <dd>{{ $activeConsent->verification_method?->label() }}</dd>
                            </div>
                        </dl>
                        <p class="peer-help" style="margin-top:12px;">You can record a new consent below if your guardian details change.</p>
                    </div>
                </section>
            @endif

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Record guardian consent</h2>
                        <p class="peer-card-sub">A parent or guardian should complete this with you.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <form method="POST" action="{{ route('peer.consent.store') }}">
                        @csrf

                        <div class="peer-form-grid">
                            <div class="peer-field">
                                <label for="guardian_name">Guardian name</label>
                                <input type="text" id="guardian_name" name="guardian_name" value="{{ old('guardian_name') }}" maxlength="120" required class="@error('guardian_name') is-invalid @enderror" autocomplete="off">
                                @error('guardian_name') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-field">
                                <label for="guardian_relationship">Relationship to you</label>
                                <input type="text" id="guardian_relationship" name="guardian_relationship" value="{{ old('guardian_relationship') }}" maxlength="50" required placeholder="e.g. Mother, father, guardian" class="@error('guardian_relationship') is-invalid @enderror">
                                @error('guardian_relationship') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-field peer-span-2">
                                <label for="guardian_contact">Guardian phone number or email</label>
                                <input type="text" id="guardian_contact" name="guardian_contact" value="{{ old('guardian_contact') }}" maxlength="120" required class="@error('guardian_contact') is-invalid @enderror" autocomplete="off">
                                <span class="peer-help">Kept private. Used only for consent or safeguarding follow-up.</span>
                                @error('guardian_contact') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="peer-field" style="margin-top:16px;">
                            <label class="peer-check" for="guardian_consent">
                                <input type="checkbox" id="guardian_consent" name="guardian_consent" value="1" @checked(old('guardian_consent'))>
                                <span>I am the parent or guardian, or the guardian has confirmed to me that they consent to my participation in CalMathics Peer Learning and have read the safety and conduct rules.</span>
                            </label>
                            @error('guardian_consent') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="peer-form-actions">
                            <button type="submit" class="peer-btn peer-btn--gold">Record consent</button>
                            <a href="{{ route('peer.profile') }}" class="peer-btn peer-btn--quiet">View my profile</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <aside class="peer-stack">
            <div class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Why we ask</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Peer Learning connects students across schools and includes minors. Guardian consent helps CalMathics protect students and meet child-protection and data-protection expectations.</p>
                    <div class="peer-note" style="margin-top:12px;">
                        Guardian contact details are encrypted. Other students never see them. CalMathics administrators can access them only when needed for consent or safeguarding.
                    </div>
                </div>
            </div>

            <div class="peer-card peer-soon-card">
                <div class="peer-card-body">
                    <span class="peer-soon-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <div>
                        <h3 style="font-size:13px;">Questions about consent?</h3>
                        <p class="peer-muted" style="margin-top:4px;">Read the <a href="{{ route('peer.guidelines') }}" style="color:var(--blue-600);font-weight:700;">safety and conduct rules</a> or contact CalMathics on WhatsApp at +233 556 391176.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</x-peer-layout>
