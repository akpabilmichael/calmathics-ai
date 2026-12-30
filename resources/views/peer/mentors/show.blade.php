@php
    $isSelf = $viewer && (int) $viewer->user_id === (int) $mentor->user_id;
    $sameSchool = $viewer && $viewer->school_id && $mentor->school_id && (int) $viewer->school_id === (int) $mentor->school_id;
@endphp

<x-peer-layout
    title="Mentor Profile"
    description="Review this mentor's approved subjects, availability and experience before sending a request."
    active="mentors"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Back to mentors</a>
        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--primary peer-btn--small">My mentoring</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-body">
                    <div class="peer-profile-head">
                        <span class="peer-avatar-large" aria-hidden="true">{{ $mentor->initials }}</span>
                        <div style="min-width:0;">
                            <h2 style="font-size:22px;">{{ $mentor->display_name }}</h2>
                            <div class="peer-profile-handle">&#64;{{ $mentor->handle }}</div>
                            <div class="peer-rating" style="margin-top:6px;">
                                @if($mentor->rating_count > 0)
                                    <span class="peer-stars">★★★★★</span>
                                    <span>{{ number_format((float) $mentor->rating_avg, 1) }} from {{ $mentor->rating_count }} mentee rating(s)</span>
                                @else
                                    <span>New mentor · no ratings yet</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="peer-tag-row" style="margin-top:14px;">
                        @if($mentor->school_verification_status->isVerified())
                            <span class="peer-pill peer-pill--success">School verified</span>
                        @else
                            <span class="peer-pill">School not verified</span>
                        @endif
                        <span class="peer-pill peer-pill--info">{{ $mentor->sessions_completed }} completed session(s)</span>
                        @if($sameSchool)
                            <span class="peer-pill">Same school</span>
                        @endif
                        @if(! $mentor->is_accepting_requests)
                            <span class="peer-pill peer-pill--warning">Not accepting requests</span>
                        @endif
                    </div>

                    <div class="peer-divider"></div>

                    <dl class="peer-kv">
                        <div class="peer-kv-row">
                            <dt>School</dt>
                            <dd>{{ $mentor->school?->name ?? 'Not linked' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Region</dt>
                            <dd>{{ $mentor->region?->name ?? '—' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>SHS level</dt>
                            <dd>{{ $mentor->shs_level?->label() ?? '—' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Programme</dt>
                            <dd>{{ $mentor->programme?->name ?? '—' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Member since</dt>
                            <dd>{{ $mentor->created_at?->format('M Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">About this mentor</h2>
                </div>
                <div class="peer-card-body">
                    @if($mentor->mentor_bio)
                        <p class="peer-muted" style="white-space:pre-line;color:#33415C;font-size:13.5px;">{{ $mentor->mentor_bio }}</p>
                    @elseif($mentor->bio)
                        <p class="peer-muted" style="white-space:pre-line;color:#33415C;font-size:13.5px;">{{ $mentor->bio }}</p>
                    @else
                        <p class="peer-muted">This mentor has not added an introduction yet.</p>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Approved subjects</h2>
                    <span class="peer-muted">CalMathics assessed</span>
                </div>
                <div class="peer-card-body">
                    @if($approvedSubjects->isEmpty())
                        <p class="peer-muted">No approved subjects are listed.</p>
                    @else
                        <div class="peer-tag-row">
                            @foreach($approvedSubjects as $mentorSubject)
                                <span class="peer-tag">{{ $mentorSubject->subject?->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Availability</h2>
                </div>
                <div class="peer-card-body">
                    @if($mentor->availabilitySlots->isEmpty())
                        <p class="peer-muted">No availability has been added yet. You can still send a request and suggest times.</p>
                    @else
                        <div class="peer-tag-row">
                            @foreach($mentor->availabilitySlots as $slot)
                                <span class="peer-pill">{{ $slot->dayLabel() }} · {{ $slot->timeLabel() }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <div class="peer-note">
                <strong>Keep communication inside CalMathics.</strong> Do not ask for or share phone numbers, email addresses, social handles or home addresses. Sessions and messages are moderated.
            </div>
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Request mentoring</h2>
                        <p class="peer-card-sub">Tell this mentor what you need help with.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    @if($canRequest)
                        <form method="POST" action="{{ route('peer.requests.store', $mentor->handle) }}">
                            @csrf

                            <div class="peer-field">
                                <label for="subject_id">Subject</label>
                                <select id="subject_id" name="subject_id" required>
                                    <option value="">Choose subject</option>
                                    @foreach($approvedSubjects as $mentorSubject)
                                        <option value="{{ $mentorSubject->curriculum_subject_id }}" @selected((string) old('subject_id') === (string) $mentorSubject->curriculum_subject_id)>{{ $mentorSubject->subject?->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="peer-field">
                                <label for="topic">Topic</label>
                                <input type="text" id="topic" name="topic" value="{{ old('topic') }}" maxlength="160" required placeholder="e.g. Projectile motion">
                                @error('topic') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="peer-field">
                                <label for="message">What do you need help with?</label>
                                <textarea id="message" name="message" maxlength="1000" required placeholder="Explain what you have tried and where you get stuck.">{{ old('message') }}</textarea>
                                <span class="peer-help">At least 20 characters. No phone numbers, emails or external links.</span>
                                @error('message') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="peer-field">
                                <label for="preferred_format">Format</label>
                                <select id="preferred_format" name="preferred_format">
                                    <option value="one_to_one" @selected(old('preferred_format') === 'one_to_one')>One-to-one</option>
                                    <option value="group" @selected(old('preferred_format') === 'group')>Group mentoring</option>
                                </select>
                            </div>

                            <div class="peer-field">
                                <label for="preferred_times">Preferred times <span class="peer-label-note">(optional)</span></label>
                                <input type="text" id="preferred_times" name="preferred_times" value="{{ old('preferred_times') }}" maxlength="500" placeholder="e.g. Weekdays after 4pm">
                            </div>

                            <div class="peer-form-actions">
                                <button type="submit" class="peer-btn peer-btn--gold peer-btn--block">Send request</button>
                            </div>
                        </form>
                    @else
                        <div class="peer-empty">
                            <strong>Requests are not available right now</strong>
                            @if($isSelf)
                                This is your own mentor profile.
                            @elseif($viewer?->isTeacherSupporter())
                                Teacher supporter accounts can browse but cannot request mentoring.
                            @elseif(! $mentor->is_accepting_requests)
                                This mentor has paused new requests.
                            @else
                                You cannot request this mentor at the moment. Check the guidelines or try another mentor.
                            @endif
                            <div style="margin-top:12px;">
                                <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Find another mentor</a>
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            @if($viewer && ! $isSelf)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <h2 class="peer-card-title">Safety</h2>
                    </div>
                    <div class="peer-card-body">
                        <details>
                            <summary style="cursor:pointer;color:var(--danger);font-size:12.5px;font-weight:700;">Report this profile</summary>
                            <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:10px;">
                                @csrf
                                <input type="hidden" name="reportable_type" value="user">
                                <input type="hidden" name="reportable_id" value="{{ $mentor->user_id }}">
                                <div class="peer-field">
                                    <label for="report_category">Reason</label>
                                    <select id="report_category" name="category" required>
                                        @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                            <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="peer-field">
                                    <label for="report_details">Details <span class="peer-label-note">(optional)</span></label>
                                    <textarea id="report_details" name="details" maxlength="2000" style="min-height:80px;"></textarea>
                                </div>
                                <button type="submit" class="peer-btn peer-btn--danger peer-btn--small peer-btn--block">Send report</button>
                            </form>
                        </details>
                        <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block" style="margin-top:12px;">Safety &amp; conduct</a>
                    </div>
                </section>
            @endif
        </aside>
    </div>
</x-peer-layout>
