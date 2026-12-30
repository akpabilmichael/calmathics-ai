@php
    $isMentor = $profile->mentor_status === \App\Enums\Peer\MentorStatus::Approved;
@endphp

<x-peer-layout
    title="My Mentoring"
    description="Manage mentoring requests, active relationships and upcoming sessions."
    active="mentoring"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Find a mentor</a>
        @if($isMentor)
            <a href="{{ route('peer.mentor.mentees') }}" class="peer-btn peer-btn--primary peer-btn--small">My mentees</a>
        @else
            <a href="{{ route('peer.mentor.apply') }}" class="peer-btn peer-btn--gold peer-btn--small">Become a mentor</a>
        @endif
    </x-slot>

    @if($profile->mentor_status === \App\Enums\Peer\MentorStatus::Applicant || $profile->mentor_status === \App\Enums\Peer\MentorStatus::Assessment)
        <div class="peer-alert peer-alert--info">
            Your mentor application is in progress. You can still request a mentor as a mentee.
            <a href="{{ route('peer.mentor.application') }}" style="text-decoration:underline;font-weight:800;">View application</a>
        </div>
    @endif

    <div class="peer-stats" style="grid-template-columns:repeat(3,minmax(0,1fr));">
        <div class="peer-stat">
            <div class="peer-stat-label">Incoming requests</div>
            <div class="peer-stat-value">{{ $incoming->count() }}</div>
            <div class="peer-stat-note">Waiting for your response</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Active relationships</div>
            <div class="peer-stat-value">{{ $mentorRelationships->count() + $menteeRelationships->count() }}</div>
            <div class="peer-stat-note">Mentor and mentee roles</div>
        </div>
        <div class="peer-stat peer-stat--gold">
            <div class="peer-stat-label">Upcoming sessions</div>
            <div class="peer-stat-value">{{ $upcomingSessions->count() }}</div>
            <div class="peer-stat-note">Structured and moderated</div>
        </div>
    </div>

    <div class="peer-stack">
        @if($incoming->isNotEmpty())
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Incoming mentoring requests</h2>
                        <p class="peer-card-sub">Accept only if you can support the subject and have capacity.</p>
                    </div>
                    <span class="peer-pill peer-pill--warning">{{ $incoming->count() }} pending</span>
                </div>
                <div class="peer-card-body">
                    <div class="peer-stack">
                        @foreach($incoming as $mentoringRequest)
                            <article class="peer-card peer-request-card" style="box-shadow:none;">
                                <div class="peer-card-body">
                                    <div class="peer-profile-head">
                                        <span class="peer-user-avatar" aria-hidden="true">{{ $mentoringRequest->mentee?->peerProfile?->initials ?? 'S' }}</span>
                                        <div>
                                            <h3 style="font-size:14px;">{{ $mentoringRequest->mentee?->peerProfile?->display_name ?? 'Student' }}</h3>
                                            <div class="peer-muted">{{ $mentoringRequest->subject?->name }} · {{ $mentoringRequest->topic }}</div>
                                        </div>
                                        <span class="peer-pill" style="margin-left:auto;">{{ $mentoringRequest->preferred_format === 'group' ? 'Group' : 'One-to-one' }}</span>
                                    </div>
                                    <p class="peer-muted" style="margin-top:10px;white-space:pre-line;color:#33415C;">{{ $mentoringRequest->message }}</p>
                                    <div class="peer-form-actions">
                                        <form method="POST" action="{{ route('peer.requests.accept', $mentoringRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="peer-btn peer-btn--gold peer-btn--small">Accept</button>
                                        </form>
                                        <details style="flex:1;min-width:220px;">
                                            <summary style="cursor:pointer;color:var(--danger);font-size:12px;font-weight:700;padding-top:8px;">Decline request</summary>
                                            <form method="POST" action="{{ route('peer.requests.decline', $mentoringRequest) }}" style="margin-top:8px;">
                                                @csrf
                                                @method('PATCH')
                                                <div class="peer-field">
                                                    <label for="decline_reason_{{ $mentoringRequest->id }}">Reason <span class="peer-label-note">(optional)</span></label>
                                                    <input type="text" id="decline_reason_{{ $mentoringRequest->id }}" name="reason" maxlength="1000" placeholder="A short, respectful reason">
                                                </div>
                                                <button type="submit" class="peer-btn peer-btn--danger peer-btn--small" style="margin-top:8px;">Decline</button>
                                            </form>
                                        </details>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="peer-card">
            <div class="peer-card-head">
                <div>
                    <h2 class="peer-card-title">Active mentoring relationships</h2>
                    <p class="peer-card-sub">Schedule sessions and keep communication inside CalMathics.</p>
                </div>
            </div>
            <div class="peer-card-body">
                @if($mentorRelationships->isEmpty() && $menteeRelationships->isEmpty())
                    <div class="peer-empty">
                        <strong>No active mentoring relationships</strong>
                        Find a mentor to start learning, or become a mentor to support another student.
                        <div style="margin-top:12px;">
                            <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--primary peer-btn--small">Find a mentor</a>
                        </div>
                    </div>
                @else
                    <div class="peer-grid peer-grid--2">
                        @foreach($menteeRelationships as $relationship)
                            <article class="peer-card" style="box-shadow:none;">
                                <div class="peer-card-body">
                                    <div class="peer-profile-head">
                                        <span class="peer-avatar-large" aria-hidden="true">{{ $relationship->mentor?->peerProfile?->initials ?? 'M' }}</span>
                                        <div>
                                            <h3 style="font-size:14px;">{{ $relationship->mentor?->peerProfile?->display_name ?? 'Mentor' }}</h3>
                                            <div class="peer-muted">Your mentor · {{ $relationship->subject?->name }}</div>
                                        </div>
                                        <span class="peer-pill peer-pill--info" style="margin-left:auto;">Mentee</span>
                                    </div>

                                    <dl class="peer-kv" style="margin-top:12px;">
                                        <div class="peer-kv-row">
                                            <dt>Sessions</dt>
                                            <dd>{{ $relationship->sessions_count }}</dd>
                                        </div>
                                        <div class="peer-kv-row">
                                            <dt>Started</dt>
                                            <dd>{{ $relationship->started_at?->format('M j, Y') }}</dd>
                                        </div>
                                    </dl>

                                    <div class="peer-form-actions">
                                        <a href="{{ route('peer.mentors.show', $relationship->mentor?->peerProfile?->handle ?? '') }}" class="peer-btn peer-btn--outline peer-btn--small">Mentor profile</a>
                                        <form method="POST" action="{{ route('peer.relationships.end', $relationship) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">End</button>
                                        </form>
                                    </div>

                                    <details style="margin-top:12px;">
                                        <summary style="cursor:pointer;color:var(--blue-600);font-size:12px;font-weight:800;">Schedule a session</summary>
                                        @include('peer.partials.schedule-session-form', ['relationship' => $relationship])
                                    </details>
                                </div>
                            </article>
                        @endforeach

                        @foreach($mentorRelationships as $relationship)
                            <article class="peer-card" style="box-shadow:none;">
                                <div class="peer-card-body">
                                    <div class="peer-profile-head">
                                        <span class="peer-avatar-large" aria-hidden="true">{{ $relationship->mentee?->peerProfile?->initials ?? 'M' }}</span>
                                        <div>
                                            <h3 style="font-size:14px;">{{ $relationship->mentee?->peerProfile?->display_name ?? 'Mentee' }}</h3>
                                            <div class="peer-muted">Your mentee · {{ $relationship->subject?->name }}</div>
                                        </div>
                                        <span class="peer-pill peer-pill--gold" style="margin-left:auto;">Mentor</span>
                                    </div>

                                    <dl class="peer-kv" style="margin-top:12px;">
                                        <div class="peer-kv-row">
                                            <dt>Sessions</dt>
                                            <dd>{{ $relationship->sessions_count }}</dd>
                                        </div>
                                        <div class="peer-kv-row">
                                            <dt>Started</dt>
                                            <dd>{{ $relationship->started_at?->format('M j, Y') }}</dd>
                                        </div>
                                    </dl>

                                    <div class="peer-form-actions">
                                        <a href="{{ route('peer.mentor.mentees') }}" class="peer-btn peer-btn--outline peer-btn--small">My mentees</a>
                                        <form method="POST" action="{{ route('peer.relationships.end', $relationship) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">End</button>
                                        </form>
                                    </div>

                                    <details style="margin-top:12px;">
                                        <summary style="cursor:pointer;color:var(--blue-600);font-size:12px;font-weight:800;">Schedule a session</summary>
                                        @include('peer.partials.schedule-session-form', ['relationship' => $relationship])
                                    </details>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="peer-card">
            <div class="peer-card-head">
                <div>
                    <h2 class="peer-card-title">Upcoming sessions</h2>
                    <p class="peer-card-sub">Sessions you have scheduled.</p>
                </div>
            </div>
            <div class="peer-card-body">
                @if($upcomingSessions->isEmpty())
                    <p class="peer-muted">No upcoming sessions. Schedule one from an active relationship above.</p>
                @else
                    <div class="peer-list">
                        @foreach($upcomingSessions as $session)
                            <div class="peer-list-item">
                                <div>
                                    <div class="peer-list-title">{{ $session->title }}</div>
                                    <div class="peer-list-meta">{{ $session->subject?->name }} · {{ $session->scheduled_start_at?->format('M j, Y g:i A') }} · {{ $session->duration_minutes }} minutes</div>
                                </div>
                                <a href="{{ route('peer.sessions.show', $session) }}" class="peer-btn peer-btn--outline peer-btn--small">Open</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="peer-card">
            <div class="peer-card-head">
                <div>
                    <h2 class="peer-card-title">Recent completed sessions</h2>
                    <p class="peer-card-sub">Your latest confirmed learning sessions.</p>
                </div>
            </div>
            <div class="peer-card-body">
                @if($recentSessions->isEmpty())
                    <p class="peer-muted">No completed sessions yet.</p>
                @else
                    <div class="peer-list">
                        @foreach($recentSessions as $session)
                            <div class="peer-list-item">
                                <div>
                                    <div class="peer-list-title">{{ $session->title }}</div>
                                    <div class="peer-list-meta">{{ $session->subject?->name }} · {{ $session->completed_at?->format('M j, Y') }}</div>
                                </div>
                                <a href="{{ route('peer.sessions.show', $session) }}" class="peer-btn peer-btn--quiet peer-btn--small">View</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        @if($sent->isNotEmpty())
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Requests you sent</h2>
                        <p class="peer-card-sub">Your recent mentoring requests.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        @foreach($sent as $mentoringRequest)
                            <div class="peer-list-item">
                                <div>
                                    <div class="peer-list-title">{{ $mentoringRequest->mentor?->peerProfile?->display_name ?? 'Mentor' }} · {{ $mentoringRequest->subject?->name }}</div>
                                    <div class="peer-list-meta">{{ $mentoringRequest->topic }} · {{ $mentoringRequest->created_at?->diffForHumans() }}</div>
                                    @if($mentoringRequest->decline_reason)
                                        <div class="peer-list-meta">Reason: {{ $mentoringRequest->decline_reason }}</div>
                                    @endif
                                </div>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span class="peer-pill peer-pill--{{ $mentoringRequest->status->tone() }}">{{ $mentoringRequest->status->label() }}</span>
                                    @if($mentoringRequest->status === \App\Enums\Peer\MentoringRequestStatus::Pending)
                                        <form method="POST" action="{{ route('peer.requests.cancel', $mentoringRequest) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">Cancel</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-peer-layout>
