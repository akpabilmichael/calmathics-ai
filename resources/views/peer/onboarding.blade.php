<x-peer-layout
    minimal
    title="Join Peer Learning"
    description="Build your academic profile so we can connect you with the right peers and subjects."
>
    @push('styles')
        <style>
            .onboarding-side { position: sticky; top: 88px; }
            .onboarding-benefits { display: grid; gap: 9px; margin-top: 12px; }
            .onboarding-benefit { display: flex; gap: 9px; color: var(--muted); font-size: 12px; line-height: 1.6; }
            .onboarding-benefit svg { width: 15px; height: 15px; color: var(--success); flex-shrink: 0; margin-top: 2px; }
            .onboarding-intro {
                display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
                padding: 17px 19px; border-radius: 16px; margin-bottom: 18px;
                background: linear-gradient(135deg, #EEF3FF, #FFF9E8);
                border: 1px solid #DCE6FB;
            }
            .onboarding-intro strong { display: block; font-family: 'Sora', sans-serif; font-size: 15px; }
            .onboarding-intro span { color: var(--muted); font-size: 12.5px; }
            .onboarding-steps { display: flex; flex-wrap: wrap; gap: 8px; }
            .onboarding-step { display: inline-flex; align-items: center; gap: 6px; color: var(--blue-600); font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; }
            .onboarding-step b { width: 19px; height: 19px; border-radius: 50%; display: grid; place-items: center; background: #fff; border: 1px solid #C9D8F2; font-size: 9.5px; }
            .onboarding-section-title { display: flex; align-items: center; gap: 9px; }
            .onboarding-section-title span {
                width: 27px; height: 27px; border-radius: 8px; display: grid; place-items: center;
                background: var(--blue-soft); color: var(--blue-600); font-size: 11px; font-weight: 800; flex-shrink: 0;
            }
            .onboarding-section-title h2 { font-size: 16px; }
            .onboarding-section-title p { color: var(--muted); font-size: 11.5px; }
            @media (max-width: 1000px) { .onboarding-side { position: static; } }
        </style>
    @endpush

    <div class="onboarding-intro">
        <div>
            <strong>Welcome, {{ auth()->user()->name }}.</strong>
            <span>You are joining with your existing CalMathics account. This profile takes about three minutes.</span>
        </div>
        <div class="onboarding-steps" aria-label="Onboarding steps">
            <span class="onboarding-step"><b>1</b> Profile</span>
            <span class="onboarding-step"><b>2</b> Subjects</span>
            <span class="onboarding-step"><b>3</b> Consent</span>
        </div>
    </div>

    <div class="peer-grid peer-grid--sidebar">
        <form method="POST" action="{{ route('peer.join.store') }}" class="peer-stack" novalidate>
            @csrf

            <section class="peer-card">
                <div class="peer-card-head">
                    <div class="onboarding-section-title">
                        <span>1</span>
                        <div>
                            <h2>Your CalMathics account</h2>
                            <p>Use the same account for AI, games and Peer Learning.</p>
                        </div>
                    </div>
                </div>
                <div class="peer-card-body">
                    <input type="hidden" name="display_name" value="{{ old('display_name', $suggestedDisplayName) }}">
                    <input type="hidden" name="handle" value="{{ old('handle', $suggestedHandle) }}">
                    <div class="peer-list">
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">{{ auth()->user()->name }}</div>
                                <div class="peer-list-meta">Signed in with your CalMathics account</div>
                            </div>
                            <span class="peer-pill peer-pill--success">Connected</span>
                        </div>
                    </div>
                    @error('display_name') <span class="peer-error">{{ $message }}</span> @enderror
                    @error('handle') <span class="peer-error">{{ $message }}</span> @enderror
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div class="onboarding-section-title">
                        <span>2</span>
                        <div>
                            <h2>Your school and region</h2>
                            <p>This helps us connect students across schools, not only within one school.</p>
                        </div>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label for="school_id">School</label>
                        <select id="school_id" name="school_id" class="@error('school_id') is-invalid @enderror">
                            <option value="">Select your school</option>
                            @foreach($schools->groupBy(fn ($school) => $school->region?->name ?? 'Other regions') as $regionName => $group)
                                <optgroup label="{{ $regionName }}">
                                    @foreach($group as $school)
                                        <option
                                            value="{{ $school->id }}"
                                            data-region-id="{{ $school->region_id }}"
                                            @selected((string) old('school_id') === (string) $school->id)
                                        >
                                            {{ $school->name }}{{ $school->district ? ' — '.$school->district : '' }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <span class="peer-help">Choose from the CalMathics school directory. If your school is not listed, request it below.</span>
                        @error('school_id') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-field">
                        <label for="region_id">Region</label>
                        <select id="region_id" name="region_id" class="@error('region_id') is-invalid @enderror">
                            <option value="">Select your region</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" @selected((string) old('region_id') === (string) $region->id)>{{ $region->name }}</option>
                            @endforeach
                        </select>
                        <span class="peer-help">If you choose a school, your region is taken from the school.</span>
                        @error('region_id') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-field" style="margin-top:16px;">
                        <label class="peer-check" for="request_school" style="font-weight:700;">
                            <input type="checkbox" id="request_school" name="request_school" value="1" @checked(old('request_school'))>
                            <span>My school is not listed. Complete the request fields below.</span>
                        </label>
                    </div>

                    <div id="schoolRequestFields">
                        <div class="peer-form-grid" style="margin-top:2px;">
                            <div class="peer-field">
                                <label for="proposed_school_name">School name</label>
                                <input type="text" id="proposed_school_name" name="proposed_school_name" value="{{ old('proposed_school_name') }}" maxlength="255" class="@error('proposed_school_name') is-invalid @enderror" placeholder="e.g. Example Senior High School">
                                @error('proposed_school_name') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-field">
                                <label for="proposed_school_district">District <span class="peer-label-note">(optional)</span></label>
                                <input type="text" id="proposed_school_district" name="proposed_school_district" value="{{ old('proposed_school_district') }}" maxlength="255" placeholder="e.g. Tamale Metro">
                            </div>
                        </div>
                        <p class="peer-help" style="margin-top:8px;">CalMathics reviews school requests. Your profile can still be completed while the school is being added.</p>
                    </div>

                    @if($schools->isEmpty())
                        <div class="peer-note peer-note--gold" style="margin-top:12px;">
                            No schools have been loaded yet. Tick <strong>My school is not listed</strong> and send a request so CalMathics can add it.
                        </div>
                    @endif
                </div>
            </section>

            @if(! $isTeacher)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <div class="onboarding-section-title">
                            <span>3</span>
                            <div>
                                <h2>Your academic level</h2>
                                <p>We use this to avoid mismatched mentoring and to suggest relevant peers.</p>
                            </div>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <div class="peer-form-grid peer-form-grid--3">
                            <div class="peer-field">
                                <label for="shs_level">SHS level</label>
                                <select id="shs_level" name="shs_level" required class="@error('shs_level') is-invalid @enderror">
                                    <option value="">Select level</option>
                                    @foreach(\App\Enums\Peer\ShsLevel::cases() as $level)
                                        <option value="{{ $level->value }}" @selected(old('shs_level') === $level->value)>{{ $level->label() }}</option>
                                    @endforeach
                                </select>
                                @error('shs_level') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="peer-field">
                                <label for="academic_programme_id">Academic programme</label>
                                <select id="academic_programme_id" name="academic_programme_id" class="@error('academic_programme_id') is-invalid @enderror">
                                    <option value="">Select programme</option>
                                    @foreach($programmes as $programme)
                                        <option value="{{ $programme->id }}" @selected((string) old('academic_programme_id') === (string) $programme->id)>{{ $programme->name }}</option>
                                    @endforeach
                                </select>
                                <span class="peer-help">Not required for Pre-SHS.</span>
                                @error('academic_programme_id') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="peer-field">
                                <label for="date_of_birth">Date of birth</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" max="{{ now()->toDateString() }}" required class="@error('date_of_birth') is-invalid @enderror">
                                <span class="peer-help">Used for age-appropriate safeguarding. Kept private.</span>
                                @error('date_of_birth') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </section>
            @else
                <div class="peer-note">
                    <strong>Teacher supporter account.</strong> You are joining as a voluntary supporter. You will not be asked to approve mentors, and no SHS level or guardian consent is required.
                </div>
            @endif

            <section class="peer-card">
                <div class="peer-card-head">
                    <div class="onboarding-section-title">
                        <span>{{ $isTeacher ? '3' : '4' }}</span>
                        <div>
                            <h2>Subjects</h2>
                            <p>Choose what you want to learn. You can later apply to mentor in subjects where you are strong.</p>
                        </div>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label>Subjects of interest <span class="peer-label-note">(choose 1–6)</span></label>
                        <div class="peer-subject-grid">
                            @foreach($subjects as $subject)
                                <label class="peer-check">
                                    <input type="checkbox" name="subject_interests[]" value="{{ $subject->id }}" @checked(in_array($subject->id, old('subject_interests', [])))>
                                    <span>{{ $subject->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('subject_interests') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-divider"></div>

                    <div class="peer-field">
                        <label>Subjects where you need help <span class="peer-label-note">(optional, up to 6)</span></label>
                        <div class="peer-subject-grid">
                            @foreach($subjects as $subject)
                                <label class="peer-check">
                                    <input type="checkbox" name="learning_needs[]" value="{{ $subject->id }}" @checked(in_array($subject->id, old('learning_needs', [])))>
                                    <span>{{ $subject->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <span class="peer-help">You can add or change these later from your profile.</span>
                    </div>
                </div>
            </section>

            @if(! $isTeacher)
                <section class="peer-card" id="guardianSection">
                    <div class="peer-card-head">
                        <div class="onboarding-section-title">
                            <span>5</span>
                            <div>
                                <h2>Guardian consent</h2>
                                <p>Required if you are under {{ $guardianConsentAge }}. Leave blank if you are {{ $guardianConsentAge }} or older.</p>
                            </div>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <div class="peer-note peer-note--gold" id="guardianHint">
                            Peer Learning serves minors, so a parent or guardian must consent before participation. Their contact details are encrypted and never shown to other students.
                        </div>

                        <div class="peer-form-grid" style="margin-top:12px;">
                            <div class="peer-field">
                                <label for="guardian_name">Guardian name</label>
                                <input type="text" id="guardian_name" name="guardian_name" value="{{ old('guardian_name') }}" maxlength="120" class="@error('guardian_name') is-invalid @enderror" autocomplete="off">
                                @error('guardian_name') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-field">
                                <label for="guardian_relationship">Relationship to you</label>
                                <input type="text" id="guardian_relationship" name="guardian_relationship" value="{{ old('guardian_relationship') }}" maxlength="50" placeholder="e.g. Mother, father, guardian" class="@error('guardian_relationship') is-invalid @enderror">
                                @error('guardian_relationship') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-field peer-span-2">
                                <label for="guardian_contact">Guardian phone number or email</label>
                                <input type="text" id="guardian_contact" name="guardian_contact" value="{{ old('guardian_contact') }}" maxlength="120" class="@error('guardian_contact') is-invalid @enderror" autocomplete="off">
                                <span class="peer-help">This is kept private and used only for consent or safeguarding follow-up.</span>
                                @error('guardian_contact') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="peer-field" style="margin-top:14px;">
                            <label class="peer-check" for="guardian_consent">
                                <input type="checkbox" id="guardian_consent" name="guardian_consent" value="1" @checked(old('guardian_consent'))>
                                <span>My parent or guardian has agreed that I can take part in CalMathics Peer Learning and has read the safety and conduct rules.</span>
                            </label>
                            @error('guardian_consent') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </section>
            @endif

            <section class="peer-card">
                <div class="peer-card-head">
                    <div class="onboarding-section-title">
                        <span>{{ $isTeacher ? '4' : '6' }}</span>
                        <div>
                            <h2>Confirm and join</h2>
                            <p>Peer Learning is free. You can leave at any time.</p>
                        </div>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label class="peer-check" for="conduct">
                            <input type="checkbox" id="conduct" name="conduct" value="1" @checked(old('conduct'))>
                            <span>I agree to the <a href="{{ route('peer.guidelines') }}" target="_blank" rel="noopener" style="color:var(--blue-600);text-decoration:underline;">Peer Learning safety and conduct rules</a>, and I will treat other students with respect.</span>
                        </label>
                        @error('conduct') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-form-actions">
                        <button type="submit" class="peer-btn peer-btn--gold">Join Peer Learning</button>
                        <a href="{{ route('peer.landing') }}" class="peer-btn peer-btn--quiet">Cancel</a>
                    </div>
                </div>
            </section>
        </form>

        <aside class="onboarding-side">
            <div class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">What you get</h2>
                </div>
                <div class="peer-card-body">
                    <div class="onboarding-benefits">
                        <span class="onboarding-benefit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            A profile that shows what you want to learn and what you can offer.
                        </span>
                        <span class="onboarding-benefit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            Access to cross-school mentors and public discussions.
                        </span>
                        <span class="onboarding-benefit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"></path></svg>
                            Points, badges and certificates for meaningful academic support.
                        </span>
                    </div>
                </div>
            </div>

            <div class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Always free</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Peer Learning does not require a CalMathics Toolkit purchase, a subscription, or a teacher's approval. It is open to SHS students across Ghana.</p>
                    <p class="peer-note" style="margin-top:12px;">Your phone number is used only for your CalMathics account. It is never shown to other students.</p>
                </div>
            </div>

            <div class="peer-card peer-soon-card">
                <div class="peer-card-body">
                    <span class="peer-soon-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <div>
                        <h3 style="font-size:13px;">Safeguarding support</h3>
                        <p class="peer-muted" style="margin-top:4px;">Report content or contact CalMathics if something feels unsafe. <a href="{{ route('peer.guidelines') }}" style="color:var(--blue-600);font-weight:700;">Read the rules</a>.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    @push('scripts')
        <script>
            (function () {
                var school = document.getElementById('school_id');
                var region = document.getElementById('region_id');
                var dob = document.getElementById('date_of_birth');
                var guardianHint = document.getElementById('guardianHint');
                var consentAge = {{ (int) $guardianConsentAge }};

                if (school && region) {
                    school.addEventListener('change', function () {
                        var option = school.options[school.selectedIndex];

                        if (option && option.dataset.regionId) {
                            region.value = option.dataset.regionId;
                        }
                    });
                }

                if (dob && guardianHint) {
                    dob.addEventListener('change', function () {
                        if (! dob.value) {
                            return;
                        }

                        var birth = new Date(dob.value + 'T00:00:00');
                        var today = new Date();
                        var age = today.getFullYear() - birth.getFullYear();
                        var month = today.getMonth() - birth.getMonth();

                        if (month < 0 || (month === 0 && today.getDate() < birth.getDate())) {
                            age--;
                        }

                        if (age < consentAge) {
                            guardianHint.classList.remove('peer-note--gold');
                            guardianHint.innerHTML = '<strong>Guardian consent is required for you.</strong> Ask a parent or guardian to review the safety rules and complete this section.';
                        }
                    });
                }
            })();
        </script>
    @endpush
</x-peer-layout>
