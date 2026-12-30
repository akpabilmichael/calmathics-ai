@php
    $isTeacher = $profile->isTeacherSupporter();
    $approvedMentor = $profile->mentor_status === \App\Enums\Peer\MentorStatus::Approved;
    $approvedSubjects = $profile->mentorSubjects->where('status', \App\Enums\Peer\MentorSubjectStatus::Approved)->count();
    $schoolVerified = $profile->school_verification_status->isVerified();
@endphp

<x-peer-layout
    title="Peer Learning"
    description="Find a mentor, become a mentor or ask a question."
    active="overview"
>
    @if(! $schoolVerified && ! $isTeacher)
        <div class="peer-alert peer-alert--info">
            Your school is not verified yet. You can still learn and answer questions. Verification is only needed before mentor approval.
            <a href="{{ route('peer.profile') }}#verification" style="text-decoration:underline;font-weight:800;">Verify school</a>
        </div>
    @endif

    <div class="peer-grid peer-grid--3" style="margin-bottom:16px;">
        <section class="peer-card">
            <div class="peer-card-head">
                <h2 class="peer-card-title">Find a Mentor</h2>
            </div>
            <div class="peer-card-body">
                <p class="peer-muted">Choose a subject and find a student who can help you.</p>
                <div class="peer-form-actions">
                    <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--primary peer-btn--small peer-btn--block">Find a mentor</a>
                </div>
                <div class="peer-muted" style="margin-top:10px;">{{ $activeMentors }} active mentor(s) · {{ $pendingSent }} request(s) waiting</div>
            </div>
        </section>

        <section class="peer-card">
            <div class="peer-card-head">
                <h2 class="peer-card-title">Be a Mentor</h2>
            </div>
            <div class="peer-card-body">
                @if($approvedMentor)
                    <p class="peer-muted">You are approved in {{ $approvedSubjects }} subject(s).</p>
                    <div class="peer-form-actions">
                        <a href="{{ route('peer.mentor.mentees') }}" class="peer-btn peer-btn--gold peer-btn--small peer-btn--block">My mentees</a>
                        <a href="{{ route('peer.mentor.availability') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block">Availability</a>
                    </div>
                    <div class="peer-muted" style="margin-top:10px;">{{ $activeMentees }} active mentee(s) · {{ $pendingIncoming }} request(s) waiting</div>
                @else
                    <p class="peer-muted">Share a subject you are good at and help another student.</p>
                    <div class="peer-form-actions">
                        <a href="{{ route('peer.mentor.apply') }}" class="peer-btn peer-btn--gold peer-btn--small peer-btn--block">Apply to mentor</a>
                    </div>
                    @if($profile->mentorApplication && $profile->mentorApplication->status->isOpen())
                        <div class="peer-muted" style="margin-top:10px;">Your application is being reviewed.</div>
                    @endif
                @endif
            </div>
        </section>

        <section class="peer-card">
            <div class="peer-card-head">
                <h2 class="peer-card-title">Public Discussions</h2>
            </div>
            <div class="peer-card-body">
                <p class="peer-muted">Ask any question. Any registered CalMathics student can answer.</p>
                <div class="peer-form-actions">
                    <a href="{{ route('peer.questions.index') }}" class="peer-btn peer-btn--primary peer-btn--small peer-btn--block">Ask a question</a>
                </div>
                <div class="peer-muted" style="margin-top:10px;">No subject or topic form. Just type your question.</div>
            </div>
        </section>
    </div>

    @if(! $isTeacher)
        <div class="peer-stats" style="margin-bottom:16px;">
            <div class="peer-stat peer-stat--gold">
                <div class="peer-stat-label">Points</div>
                <div class="peer-stat-value">{{ number_format($profile->points_balance) }}</div>
            </div>
            <div class="peer-stat">
                <div class="peer-stat-label">Mentor sessions</div>
                <div class="peer-stat-value">{{ number_format($profile->sessions_completed) }}</div>
            </div>
            <div class="peer-stat">
                <div class="peer-stat-label">Active mentors</div>
                <div class="peer-stat-value">{{ $activeMentors }}</div>
            </div>
        </div>
    @endif

    @if($upcomingSessions->isNotEmpty())
        <section class="peer-card" style="margin-bottom:16px;">
            <div class="peer-card-head">
                <h2 class="peer-card-title">Upcoming sessions</h2>
                <a href="{{ route('peer.mentoring.index') }}" class="peer-card-link">My mentoring</a>
            </div>
            <div class="peer-card-body">
                <div class="peer-list">
                    @foreach($upcomingSessions as $session)
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">{{ $session->title }}</div>
                                <div class="peer-list-meta">{{ $session->subject?->name }} · {{ $session->scheduled_start_at?->format('M j, Y g:i A') }}</div>
                            </div>
                            <a href="{{ route('peer.sessions.show', $session) }}" class="peer-btn peer-btn--outline peer-btn--small">Open</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="peer-grid peer-grid--2">
        <section class="peer-card">
            <div class="peer-card-head">
                <h2 class="peer-card-title">My mentoring</h2>
            </div>
            <div class="peer-card-body">
                <div class="peer-list">
                    <div class="peer-list-item">
                        <div>
                            <div class="peer-list-title">Active mentors</div>
                            <div class="peer-list-meta">Students helping you</div>
                        </div>
                        <strong>{{ $activeMentors }}</strong>
                    </div>
                    <div class="peer-list-item">
                        <div>
                            <div class="peer-list-title">Completed sessions</div>
                            <div class="peer-list-meta">Recent confirmed sessions</div>
                        </div>
                        <strong>{{ $recentSessions->count() }}</strong>
                    </div>
                </div>
                <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:12px;">Open my mentoring</a>
            </div>
        </section>

        <section class="peer-card">
            <div class="peer-card-head">
                <h2 class="peer-card-title">My profile</h2>
            </div>
            <div class="peer-card-body">
                <div class="peer-list">
                    <div class="peer-list-item">
                        <div>
                            <div class="peer-list-title">{{ $profile->display_name }}</div>
                            <div class="peer-list-meta">&#64;{{ $profile->handle }}</div>
                        </div>
                        <span class="peer-pill peer-pill--{{ $profile->participation_status->tone() }}">{{ $profile->participation_status->label() }}</span>
                    </div>
                    <div class="peer-list-item">
                        <div>
                            <div class="peer-list-title">School</div>
                            <div class="peer-list-meta">{{ $profile->school?->name ?? 'Not linked' }}</div>
                        </div>
                    </div>
                </div>
                <div class="peer-form-actions">
                    <a href="{{ route('peer.profile') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block">View profile</a>
                    <a href="{{ route('peer.profile.edit') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block">Edit profile</a>
                </div>
            </div>
        </section>
    </div>
</x-peer-layout>
