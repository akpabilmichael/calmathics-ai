@php
    $isApproved = $application->status === \App\Enums\Peer\MentorApplicationStatus::Approved;
    $isRejected = $application->status === \App\Enums\Peer\MentorApplicationStatus::Rejected;
    $isOpen = $application->status->isOpen();
    $availability = $application->availability ?? [];
    $dayLabels = config('peer.availability.days', []);
    $timeLabels = config('peer.availability.times', []);
    $availabilityDays = collect($availability['days'] ?? [])->map(fn ($day) => $dayLabels[$day] ?? $day);
    $availabilityTimes = collect($availability['times'] ?? [])->map(fn ($time) => $timeLabels[$time] ?? $time);
@endphp

<x-peer-layout
    title="Mentor Application"
    description="Track your mentor application, subject assessments and CalMathics decision."
    active="mentor-apply"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Find a mentor</a>
        @if($isApproved)
            <a href="{{ route('peer.mentor.mentees') }}" class="peer-btn peer-btn--primary peer-btn--small">My mentees</a>
        @endif
    </x-slot>

    @if($isApproved)
        <div class="peer-alert peer-alert--success">
            <strong>You are an approved peer mentor.</strong> Your approved subjects now appear in mentor discovery. Keep your availability and mentee load up to date.
        </div>
    @elseif($isRejected)
        <div class="peer-alert peer-alert--danger">
            <strong>Your mentor application was not approved.</strong>
            @if($application->rejection_reason)
                <div style="margin-top:6px;">{{ $application->rejection_reason }}</div>
            @endif
            <div style="margin-top:8px;"><a href="{{ route('peer.mentor.apply') }}" class="peer-btn peer-btn--small peer-btn--danger">Apply again</a></div>
        </div>
    @else
        <div class="peer-alert peer-alert--info">
            Your application is with CalMathics. You will be notified when a subject decision is made.
        </div>
    @endif

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Application status</h2>
                        <p class="peer-card-sub">Submitted {{ $application->submitted_at?->format('M j, Y g:i A') ?? $application->created_at?->format('M j, Y') }} · attempt {{ $application->attempts }}</p>
                    </div>
                    <span class="peer-pill peer-pill--{{ $application->status->tone() }}">{{ $application->status->label() }}</span>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">Application received</div>
                                <div class="peer-list-meta">Motivation, strengths, subjects and availability.</div>
                            </div>
                            <span class="peer-pill peer-pill--success">Done</span>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">Subject assessment</div>
                                <div class="peer-list-meta">Automatic quiz where available, otherwise a manual CalMathics assessment.</div>
                            </div>
                            <span class="peer-pill {{ $application->subjects->whereIn('status', [\App\Enums\Peer\MentorApplicationSubjectStatus::AssessmentCompleted, \App\Enums\Peer\MentorApplicationSubjectStatus::Approved])->isNotEmpty() ? 'peer-pill--success' : 'peer-pill--warning' }}">
                                {{ $application->subjects->whereIn('status', [\App\Enums\Peer\MentorApplicationSubjectStatus::AssessmentCompleted, \App\Enums\Peer\MentorApplicationSubjectStatus::Approved])->count() }}/{{ $application->subjects->count() }} complete
                            </span>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">CalMathics decision</div>
                                <div class="peer-list-meta">Each subject is approved separately.</div>
                            </div>
                            <span class="peer-pill peer-pill--{{ $application->status->tone() }}">{{ $application->status->label() }}</span>
                        </div>
                    </div>

                    @if($application->decision_notes)
                        <div class="peer-note" style="margin-top:12px;">
                            <strong>Reviewer note:</strong> {{ $application->decision_notes }}
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Subject assessments</h2>
                        <p class="peer-card-sub">Only approved subjects appear in mentor discovery.</p>
                    </div>
                </div>
                <div class="peer-table-wrap" style="overflow-x:auto;">
                    <table class="peer-table" style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:#F8FAFF;color:var(--muted);text-align:left;">
                                <th style="padding:10px 14px;font-size:10.5px;letter-spacing:0.06em;text-transform:uppercase;">Subject</th>
                                <th style="padding:10px 14px;font-size:10.5px;letter-spacing:0.06em;text-transform:uppercase;">Status</th>
                                <th style="padding:10px 14px;font-size:10.5px;letter-spacing:0.06em;text-transform:uppercase;">Score</th>
                                <th style="padding:10px 14px;font-size:10.5px;letter-spacing:0.06em;text-transform:uppercase;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($application->subjects as $subject)
                                <tr style="border-bottom:1px solid #EDF1F8;">
                                    <td style="padding:11px 14px;font-size:12.5px;font-weight:700;">{{ $subject->subject?->name ?? 'Subject' }}</td>
                                    <td style="padding:11px 14px;"><span class="peer-pill peer-pill--{{ $subject->status->tone() }}">{{ $subject->status->label() }}</span></td>
                                    <td style="padding:11px 14px;font-size:12.5px;">{{ $subject->score !== null ? number_format((float) $subject->score, 0).'%' : '—' }}</td>
                                    <td style="padding:11px 14px;">
                                        @if(in_array($subject->status, [\App\Enums\Peer\MentorApplicationSubjectStatus::Requested, \App\Enums\Peer\MentorApplicationSubjectStatus::AssessmentPending], true))
                                            @if($autoAssessable[$subject->id] ?? false)
                                                <a href="{{ route('peer.mentor.assessment.show', $subject) }}" class="peer-btn peer-btn--primary peer-btn--small">Start assessment</a>
                                            @else
                                                <span class="peer-muted">Manual assessment by CalMathics</span>
                                            @endif
                                        @elseif($subject->status === \App\Enums\Peer\MentorApplicationSubjectStatus::AssessmentCompleted)
                                            <span class="peer-muted">Awaiting CalMathics review</span>
                                        @elseif($subject->notes)
                                            <span class="peer-muted">{{ $subject->notes }}</span>
                                        @else
                                            <span class="peer-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="peer-card-body" style="border-top:1px solid var(--line);">
                    <p class="peer-help">The pass mark for automatic subject assessments is 70%. A passed quiz still requires CalMathics approval.</p>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Your application</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label>Motivation</label>
                        <p class="peer-muted" style="white-space:pre-line;color:#33415C;">{{ $application->motivation ?: 'Not provided' }}</p>
                    </div>
                    <div class="peer-divider"></div>
                    <div class="peer-field">
                        <label>Academic strengths</label>
                        <p class="peer-muted" style="white-space:pre-line;color:#33415C;">{{ $application->academic_strengths ?: 'Not provided' }}</p>
                    </div>
                    @if($application->experience)
                        <div class="peer-divider"></div>
                        <div class="peer-field">
                            <label>Experience</label>
                            <p class="peer-muted" style="white-space:pre-line;color:#33415C;">{{ $application->experience }}</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Availability</h2>
                </div>
                <div class="peer-card-body">
                    @if($availabilityDays->isEmpty() && $availabilityTimes->isEmpty())
                        <p class="peer-muted">No availability recorded.</p>
                    @else
                        @if($availabilityDays->isNotEmpty())
                            <div class="peer-mini-title" style="font-size:10.5px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:var(--muted);">Days</div>
                            <div class="peer-tag-row" style="margin-top:6px;">
                                @foreach($availabilityDays as $day)
                                    <span class="peer-tag">{{ $day }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($availabilityTimes->isNotEmpty())
                            <div class="peer-mini-title" style="font-size:10.5px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:var(--muted);margin-top:12px;">Times</div>
                            <div class="peer-tag-row" style="margin-top:6px;">
                                @foreach($availabilityTimes as $time)
                                    <span class="peer-tag">{{ $time }}</span>
                                @endforeach
                            </div>
                        @endif
                    @endif
                    @if(in_array($application->status, [\App\Enums\Peer\MentorApplicationStatus::Submitted, \App\Enums\Peer\MentorApplicationStatus::UnderReview, \App\Enums\Peer\MentorApplicationStatus::Assessment, \App\Enums\Peer\MentorApplicationStatus::Approved], true))
                        <a href="{{ route('peer.mentor.availability') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:12px;">Manage availability</a>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">School status</h2>
                </div>
                <div class="peer-card-body">
                    <span class="peer-pill peer-pill--{{ $profile->school_verification_status->tone() }}">{{ $profile->school_verification_status->label() }}</span>
                    <p class="peer-help" style="margin-top:8px;">A verified school is normally required before approval. CalMathics may record an override after review.</p>
                    @if(! $profile->school_verification_status->isVerified())
                        <a href="{{ route('peer.profile') }}#verification" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:10px;">Verify my school</a>
                    @endif
                </div>
            </section>

            @if($isOpen)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <h2 class="peer-card-title">Withdraw application</h2>
                    </div>
                    <div class="peer-card-body">
                        <p class="peer-muted">You can withdraw while the application is still under review. You can apply again later.</p>
                        <form method="POST" action="{{ route('peer.mentor.application.withdraw', $application) }}" style="margin-top:10px;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="peer-btn peer-btn--danger peer-btn--small peer-btn--block">Withdraw application</button>
                        </form>
                    </div>
                </section>
            @endif
        </aside>
    </div>
</x-peer-layout>
