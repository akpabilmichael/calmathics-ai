<x-peer-layout
    title="My Mentees"
    description="Manage incoming mentoring requests, your active mentees and your availability."
    active="mentoring"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentor.availability') }}" class="peer-btn peer-btn--outline peer-btn--small">Availability</a>
        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--primary peer-btn--small">My mentoring</a>
    </x-slot>

    <div class="peer-card" style="margin-bottom:16px;">
        <div class="peer-card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
            <div>
                <h2 class="peer-card-title">Request status</h2>
                <p class="peer-card-sub">You are {{ $profile->is_accepting_requests ? 'accepting' : 'not accepting' }} new mentoring requests.</p>
            </div>
            <form method="POST" action="{{ route('peer.mentor.accepting') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="peer-btn {{ $profile->is_accepting_requests ? 'peer-btn--quiet' : 'peer-btn--gold' }} peer-btn--small">
                    {{ $profile->is_accepting_requests ? 'Pause new requests' : 'Start accepting requests' }}
                </button>
            </form>
        </div>
    </div>

    <section class="peer-card">
        <div class="peer-card-head">
            <div>
                <h2 class="peer-card-title">Incoming requests</h2>
                <p class="peer-card-sub">Students waiting for your response.</p>
            </div>
            <span class="peer-pill peer-pill--{{ $pendingRequests->isEmpty() ? 'neutral' : 'warning' }}">{{ $pendingRequests->count() }} pending</span>
        </div>
        <div class="peer-card-body">
            @if($pendingRequests->isEmpty())
                <div class="peer-empty">
                    <strong>No pending requests</strong>
                    Keep your availability up to date so mentees can find you.
                </div>
            @else
                <div class="peer-stack">
                    @foreach($pendingRequests as $mentoringRequest)
                        <article class="peer-card peer-request-card" style="box-shadow:none;">
                            <div class="peer-card-body">
                                <div class="peer-profile-head">
                                    <span class="peer-user-avatar" aria-hidden="true">{{ $mentoringRequest->mentee?->peerProfile?->initials ?? 'S' }}</span>
                                    <div>
                                        <h3 style="font-size:14px;">{{ $mentoringRequest->mentee?->peerProfile?->display_name ?? 'Student' }}</h3>
                                        <div class="peer-muted">{{ $mentoringRequest->subject?->name }} · {{ $mentoringRequest->topic }}</div>
                                    </div>
                                    <span class="peer-pill peer-pill--warning" style="margin-left:auto;">{{ $mentoringRequest->created_at?->diffForHumans() }}</span>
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
            @endif
        </div>
    </section>

    <section class="peer-card">
        <div class="peer-card-head">
            <div>
                <h2 class="peer-card-title">Active mentees</h2>
                <p class="peer-card-sub">Your current mentoring relationships.</p>
            </div>
            <span class="peer-muted">{{ $relationships->count() }} active</span>
        </div>
        <div class="peer-card-body">
            @if($relationships->isEmpty())
                <div class="peer-empty">
                    <strong>No active mentees yet</strong>
                    When you accept a request, the mentee appears here.
                </div>
            @else
                <div class="peer-grid peer-grid--2">
                    @foreach($relationships as $relationship)
                        <article class="peer-card" style="box-shadow:none;">
                            <div class="peer-card-body">
                                <div class="peer-profile-head">
                                    <span class="peer-avatar-large" aria-hidden="true">{{ $relationship->mentee?->peerProfile?->initials ?? 'M' }}</span>
                                    <div>
                                        <h3 style="font-size:14px;">{{ $relationship->mentee?->peerProfile?->display_name ?? 'Mentee' }}</h3>
                                        <div class="peer-muted">{{ $relationship->subject?->name }}</div>
                                    </div>
                                </div>
                                <dl class="peer-kv" style="margin-top:12px;">
                                    <div class="peer-kv-row">
                                        <dt>School</dt>
                                        <dd>{{ $relationship->mentee?->peerProfile?->school?->name ?? 'Not linked' }}</dd>
                                    </div>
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
                                    <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--primary peer-btn--small">Open mentoring</a>
                                    <form method="POST" action="{{ route('peer.relationships.end', $relationship) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">End relationship</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-peer-layout>
