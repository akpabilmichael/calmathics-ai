@php
    $isTeacher = $profile->isTeacherSupporter();
    $activeConsent = $profile->activeGuardianConsent;
    $verificationPending = $latestVerification
        && $latestVerification->status === \App\Enums\Peer\VerificationStatus::Pending;
    $schoolRequestPending = $latestSchoolRequest
        && $latestSchoolRequest->status === \App\Enums\Peer\SchoolRequestStatus::Pending;
@endphp

<x-peer-layout
    title="My Profile"
    description="Your academic identity, subjects, school verification and privacy settings."
    active="profile"
>
    <x-slot name="actions">
        <a href="{{ route('peer.profile.edit') }}" class="peer-btn peer-btn--outline peer-btn--small">Edit profile</a>
        <a href="{{ route('peer.overview') }}" class="peer-btn peer-btn--primary peer-btn--small">Back to Peer Learning</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">About you</h2>
                        <p class="peer-card-sub">This is what other students will see, apart from your private account details.</p>
                    </div>
                    <span class="peer-pill peer-pill--{{ $profile->participation_status->tone() }}">{{ $profile->participation_status->label() }}</span>
                </div>
                <div class="peer-card-body">
                    <div class="peer-tag-row">
                        <span class="peer-pill peer-pill--info">{{ $isTeacher ? 'Teacher supporter' : 'Student' }}</span>
                        @if($profile->school_verification_status->isVerified())
                            <span class="peer-pill peer-pill--success">School verified</span>
                        @endif
                        @if($profile->mentor_status->isApproved())
                            <span class="peer-pill peer-pill--gold">Approved mentor</span>
                        @endif
                    </div>

                    <div class="peer-divider"></div>

                    @if($profile->bio)
                        <p class="peer-muted" style="white-space:pre-line;color:#33415C;font-size:13.5px;">{{ $profile->bio }}</p>
                    @else
                        <p class="peer-muted">No introduction yet. Add a short note about what you are studying and what you would like help with.</p>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Subjects</h2>
                        <p class="peer-card-sub">Learning interests and the subjects where you need support.</p>
                    </div>
                    <a href="{{ route('peer.profile.edit') }}" class="peer-btn peer-btn--quiet peer-btn--small">Manage</a>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label>Interested in</label>
                        @if($profile->subjectInterests->isEmpty())
                            <p class="peer-muted">No subjects selected.</p>
                        @else
                            <div class="peer-tag-row">
                                @foreach($profile->subjectInterests as $interest)
                                    <span class="peer-tag">{{ $interest->subject?->name ?? 'Subject' }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if(! $isTeacher)
                        <div class="peer-divider"></div>
                        <div class="peer-field">
                            <label>Needs help with</label>
                            @if($profile->learningNeeds->isEmpty())
                                <p class="peer-muted">No learning needs added yet.</p>
                            @else
                                <div class="peer-list">
                                    @foreach($profile->learningNeeds as $need)
                                        <div class="peer-list-item">
                                            <div>
                                                <div class="peer-list-title">{{ $need->subject?->name ?? 'Subject' }}</div>
                                                <div class="peer-list-meta">{{ $need->priority?->label() ?? 'Some help' }}</div>
                                            </div>
                                            <span class="peer-pill peer-pill--info">Focus</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Mentoring</h2>
                        <p class="peer-card-sub">Mentor status is assessed per subject by CalMathics.</p>
                    </div>
                    <span class="peer-pill peer-pill--{{ $profile->mentor_status->tone() }}">{{ $profile->mentor_status->label() }}</span>
                </div>
                <div class="peer-card-body">
                    @if($profile->mentor_status === \App\Enums\Peer\MentorStatus::Approved)
                        <div class="peer-field">
                            <label>Approved subjects</label>
                            @if($approvedMentorSubjects->isEmpty())
                                <p class="peer-muted">No approved subjects are listed.</p>
                            @else
                                <div class="peer-tag-row">
                                    @foreach($approvedMentorSubjects as $mentorSubject)
                                        <span class="peer-tag">{{ $mentorSubject->subject?->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="peer-divider"></div>

                        <div class="peer-field">
                            <label>Availability</label>
                            @if($availabilitySlots->isEmpty())
                                <p class="peer-muted">No availability set.</p>
                            @else
                                <div class="peer-tag-row">
                                    @foreach($availabilitySlots as $slot)
                                        <span class="peer-pill">{{ $slot->dayLabel() }} · {{ $slot->timeLabel() }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="peer-form-actions">
                            <a href="{{ route('peer.mentor.mentees') }}" class="peer-btn peer-btn--gold peer-btn--small">My mentees</a>
                            <a href="{{ route('peer.mentor.availability') }}" class="peer-btn peer-btn--outline peer-btn--small">Manage availability</a>
                        </div>
                    @elseif($mentorApplication)
                        <p class="peer-muted">
                            Your mentor application is {{ strtolower($mentorApplication->status->label()) }}.
                            {{ $mentorApplication->subjects->count() }} subject(s) requested.
                        </p>
                        <div class="peer-form-actions">
                            <a href="{{ route('peer.mentor.application') }}" class="peer-btn peer-btn--primary peer-btn--small">View application</a>
                        </div>
                    @else
                        <p class="peer-muted">Share what you know. Apply to become a peer mentor in the subjects you are strong in.</p>
                        <div class="peer-form-actions">
                            <a href="{{ route('peer.mentor.apply') }}" class="peer-btn peer-btn--gold peer-btn--small">Become a mentor</a>
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card" id="verification">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">School verification</h2>
                        <p class="peer-card-sub">Verification is independent of any teacher's approval.</p>
                    </div>
                    <span class="peer-pill peer-pill--{{ $profile->school_verification_status->tone() }}">{{ $profile->school_verification_status->label() }}</span>
                </div>
                <div class="peer-card-body">
                    <dl class="peer-kv">
                        <div class="peer-kv-row">
                            <dt>School</dt>
                            <dd>{{ $profile->school?->name ?? 'Not linked' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Region</dt>
                            <dd>{{ $profile->region?->name ?? '—' }}</dd>
                        </div>
                        @if($profile->school_verified_at)
                            <div class="peer-kv-row">
                                <dt>Verified on</dt>
                                <dd>{{ $profile->school_verified_at->format('M j, Y') }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if(! $profile->school_id)
                        <div class="peer-note peer-note--gold" style="margin-top:14px;">
                            Your school is not linked yet. Request it below and CalMathics will review it.
                        </div>

                        @if($schoolRequestPending)
                            <div class="peer-note" style="margin-top:12px;">
                                <strong>Request pending:</strong> {{ $latestSchoolRequest->proposed_name }}.
                                CalMathics will review it shortly.
                            </div>
                        @else
                            <form method="POST" action="{{ route('peer.school-requests.store') }}" style="margin-top:14px;">
                                @csrf
                                <div class="peer-form-grid">
                                    <div class="peer-field peer-span-2">
                                        <label for="proposed_name">School name</label>
                                        <input type="text" id="proposed_name" name="proposed_name" value="{{ old('proposed_name') }}" maxlength="255" required class="@error('proposed_name') is-invalid @enderror" placeholder="e.g. Example Senior High School">
                                        @error('proposed_name') <span class="peer-error">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="peer-field">
                                        <label for="request_region_id">Region</label>
                                        <select id="request_region_id" name="region_id" required class="@error('region_id') is-invalid @enderror">
                                            <option value="">Select region</option>
                                            @foreach($regions as $region)
                                                <option value="{{ $region->id }}" @selected((string) old('region_id', $profile->region_id) === (string) $region->id)>{{ $region->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('region_id') <span class="peer-error">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="peer-field">
                                        <label for="request_district">District <span class="peer-label-note">(optional)</span></label>
                                        <input type="text" id="request_district" name="district" value="{{ old('district') }}" maxlength="255" placeholder="e.g. Tamale Metro">
                                    </div>
                                </div>
                                <div class="peer-form-actions">
                                    <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Send school request</button>
                                </div>
                            </form>
                        @endif
                    @else
                        @if($latestVerification)
                            <div class="peer-note" style="margin-top:14px;">
                                <strong>Latest verification:</strong> {{ $latestVerification->status->label() }}
                                @if($latestVerification->created_at)
                                    · submitted {{ $latestVerification->created_at->format('M j, Y') }}
                                @endif
                                @if($latestVerification->review_notes)
                                    <div style="margin-top:6px;"><strong>Reviewer note:</strong> {{ $latestVerification->review_notes }}</div>
                                @endif
                            </div>
                        @endif

                        @if($profile->school_verification_status->isVerified())
                            <div class="peer-note" style="margin-top:12px;background:var(--success-bg);border-color:var(--success-line);color:var(--success);">
                                Your school affiliation has been confirmed by CalMathics.
                            </div>
                        @elseif($verificationPending)
                            <div class="peer-note peer-note--gold" style="margin-top:12px;">
                                Your document is under review. You can continue using Peer Learning while you wait.
                            </div>
                        @else
                            <form method="POST" action="{{ route('peer.school-verifications.store') }}" enctype="multipart/form-data" style="margin-top:14px;">
                                @csrf
                                <div class="peer-field">
                                    <label for="evidence">Upload a school document</label>
                                    <input type="file" id="evidence" name="evidence" accept=".jpg,.jpeg,.png,.pdf" required class="@error('evidence') is-invalid @enderror">
                                    <span class="peer-help">School ID card, admission letter or recent report card. JPG, PNG or PDF, up to 2 MB. Stored privately.</span>
                                    @error('evidence') <span class="peer-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="peer-form-actions">
                                    <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Upload for review</button>
                                </div>
                            </form>
                        @endif
                    @endif
                </div>
            </section>

            @if($profile->isMinor())
                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Guardian consent</h2>
                            <p class="peer-card-sub">Required for students under 18.</p>
                        </div>
                        <span class="peer-pill peer-pill--{{ $activeConsent ? 'success' : 'warning' }}">{{ $activeConsent ? 'Recorded' : 'Needs attention' }}</span>
                    </div>
                    <div class="peer-card-body">
                        @if($activeConsent)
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
                                    <dt>Recorded</dt>
                                    <dd>{{ $activeConsent->consented_at?->format('M j, Y') }}</dd>
                                </div>
                                <div class="peer-kv-row">
                                    <dt>Verification</dt>
                                    <dd>{{ $activeConsent->verification_method?->label() }}</dd>
                                </div>
                            </dl>
                            <div class="peer-form-actions">
                                <a href="{{ route('peer.consent.show') }}" class="peer-btn peer-btn--outline peer-btn--small">Update consent</a>
                            </div>
                        @else
                            <div class="peer-note peer-note--gold">
                                Guardian consent has not been recorded. Your participation may be paused until it is.
                            </div>
                            <div class="peer-form-actions">
                                <a href="{{ route('peer.consent.show') }}" class="peer-btn peer-btn--gold peer-btn--small">Record guardian consent</a>
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-body">
                    <div class="peer-profile-head">
                        <span class="peer-avatar-large" aria-hidden="true">{{ $profile->initials }}</span>
                        <div>
                            <h2>{{ $profile->display_name }}</h2>
                            <div class="peer-profile-handle">&#64;{{ $profile->handle }}</div>
                        </div>
                    </div>

                    <div class="peer-divider"></div>

                    <dl class="peer-kv">
                        <div class="peer-kv-row">
                            <dt>School</dt>
                            <dd>{{ $profile->school?->name ?? 'Not linked' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Region</dt>
                            <dd>{{ $profile->region?->name ?? '—' }}</dd>
                        </div>
                        @if(! $isTeacher)
                            <div class="peer-kv-row">
                                <dt>SHS level</dt>
                                <dd>{{ $profile->shs_level?->label() ?? '—' }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Programme</dt>
                                <dd>{{ $profile->programme?->name ?? '—' }}</dd>
                            </div>
                        @endif
                        <div class="peer-kv-row">
                            <dt>School status</dt>
                            <dd><span class="peer-pill peer-pill--{{ $profile->school_verification_status->tone() }}">{{ $profile->school_verification_status->label() }}</span></dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Mentor status</dt>
                            <dd><span class="peer-pill peer-pill--{{ $profile->mentor_status->tone() }}">{{ $profile->mentor_status->label() }}</span></dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Member since</dt>
                            <dd>{{ $profile->created_at?->format('M Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Account and privacy</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Your phone number is used for your CalMathics account and is never shown to other students.</p>
                    <div class="peer-list" style="margin-top:10px;">
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">CalMathics account</div>
                                <div class="peer-list-meta">{{ auth()->user()->name }}</div>
                            </div>
                            <a href="{{ route('profile') }}" class="peer-btn peer-btn--quiet peer-btn--small">Open</a>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">Phone verification</div>
                                <div class="peer-list-meta">Required for student features</div>
                            </div>
                            <span class="peer-pill peer-pill--success">Verified</span>
                        </div>
                    </div>
                    <div class="peer-form-actions">
                        <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block">Safety &amp; privacy</a>
                    </div>
                </div>
            </section>

            <section class="peer-card peer-soon-card">
                <div class="peer-card-body">
                    <span class="peer-soon-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <div>
                        <h3 style="font-size:13px;">Need to correct your date of birth?</h3>
                        <p class="peer-muted" style="margin-top:4px;">Date of birth is locked to protect age-based safeguarding. Contact CalMathics support to correct it.</p>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
