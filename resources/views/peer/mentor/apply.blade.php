@php
    $selectedSubjects = old('subjects', $application?->subjects->pluck('curriculum_subject_id')->all() ?? []);
    $availability = $application?->availability ?? [];
    $selectedDays = old('availability_days', $availability['days'] ?? []);
    $selectedTimes = old('availability_times', $availability['times'] ?? []);
@endphp

<x-peer-layout
    title="Become a Peer Mentor"
    description="Share what you know, help another student and build leadership and teaching skills."
    active="mentor-apply"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--outline peer-btn--small">My mentoring</a>
        <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--quiet peer-btn--small">Mentor rules</a>
    </x-slot>

    <div class="peer-note peer-note--gold" style="margin-bottom:16px;">
        <strong>Mentor status is assessed.</strong> Every applicant is reviewed by CalMathics. You will complete a short subject assessment where a question pool is available, and an administrator makes the final decision. Applying does not automatically make you a mentor.
    </div>

    @if($application && $application->status === \App\Enums\Peer\MentorApplicationStatus::Rejected)
        <div class="peer-alert peer-alert--danger">
            Your previous application was not approved.
            @if($application->rejection_reason)
                <div style="margin-top:6px;">{{ $application->rejection_reason }}</div>
            @endif
            You can apply again below.
        </div>
    @endif

    <div class="peer-grid peer-grid--sidebar">
        <form method="POST" action="{{ route('peer.mentor.apply.store') }}" class="peer-stack">
            @csrf

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Subjects you can support</h2>
                        <p class="peer-card-sub">Choose up to three subjects. You will be assessed in each subject before approval.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-subject-grid">
                        @foreach($subjects as $subject)
                            <label class="peer-check">
                                <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" @checked(in_array($subject->id, $selectedSubjects))>
                                <span>{{ $subject->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('subjects') <span class="peer-error">{{ $message }}</span> @enderror
                    <p class="peer-help" style="margin-top:8px;">You can be a mentor in some subjects and a mentee in others.</p>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Mentoring availability</h2>
                        <p class="peer-card-sub">When are you usually free to support a peer?</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label>Days</label>
                        <div class="peer-check-grid">
                            @foreach(config('peer.availability.days') as $value => $label)
                                <label class="peer-check">
                                    <input type="checkbox" name="availability_days[]" value="{{ $value }}" @checked(in_array($value, $selectedDays))>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="peer-field">
                        <label>Times</label>
                        <div class="peer-check-grid">
                            @foreach(config('peer.availability.times') as $value => $label)
                                <label class="peer-check">
                                    <input type="checkbox" name="availability_times[]" value="{{ $value }}" @checked(in_array($value, $selectedTimes))>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Confirm your commitment</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label class="peer-check" for="mentor_conduct">
                            <input type="checkbox" id="mentor_conduct" name="mentor_conduct" value="1" @checked(old('mentor_conduct'))>
                            <span>I will follow the mentor responsibilities and safeguarding rules, keep communication inside CalMathics, and never request personal contact details from a mentee.</span>
                        </label>
                        @error('mentor_conduct') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-form-actions">
                        <button type="submit" class="peer-btn peer-btn--gold">Submit mentor application</button>
                        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--quiet">Cancel</a>
                    </div>
                </div>
            </section>
        </form>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">How review works</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">1. Application</div>
                                <div class="peer-list-meta">CalMathics checks your subjects and school status.</div>
                            </div>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">2. Subject assessment</div>
                                <div class="peer-list-meta">A short quiz where a question pool exists, or a manual assessment.</div>
                            </div>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">3. Decision</div>
                                <div class="peer-list-meta">An administrator approves or rejects each subject. Only approved subjects appear in discovery.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">School verification</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">A verified school is required before mentor approval unless CalMathics records an override. Verification is independent of any teacher's approval.</p>
                    <a href="{{ route('peer.profile') }}#verification" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:10px;">Verify my school</a>
                </div>
            </section>

            <section class="peer-card peer-soon-card">
                <div class="peer-card-body">
                    <span class="peer-soon-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <div>
                        <h3 style="font-size:13px;">Safeguarding reminder</h3>
                        <p class="peer-muted" style="margin-top:4px;">Mentors never ask for phone numbers, addresses or social handles. Report anything unsafe immediately.</p>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
