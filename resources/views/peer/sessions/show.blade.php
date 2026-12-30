@php
    $isMentor = $session->isMentor(auth()->user());
    $canPost = $session->status->isOpen();
    $menteeParticipants = $session->participants->where('role', \App\Enums\Peer\SessionRole::Mentee);
@endphp

<x-peer-layout
    title="Mentoring Session"
    description="A structured, moderated learning session. Keep communication inside CalMathics."
    active="mentoring"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--outline peer-btn--small">My mentoring</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">{{ $session->title }}</h2>
                        <p class="peer-card-sub">{{ $session->subject?->name }} · {{ $session->scheduled_start_at?->format('M j, Y g:i A') }} · {{ $session->duration_minutes }} minutes</p>
                    </div>
                    <span class="peer-pill peer-pill--{{ $session->status->tone() }}">{{ $session->status->label() }}</span>
                </div>
                <div class="peer-card-body">
                    <div class="peer-tag-row">
                        <span class="peer-pill peer-pill--info">{{ $session->format?->label() ?? 'One-to-one' }}</span>
                        <span class="peer-pill">Mentor: {{ $session->mentor?->peerProfile?->display_name ?? 'Mentor' }}</span>
                        @if($counterpart)
                            <span class="peer-pill">With {{ $counterpart->display_name }}</span>
                        @endif
                    </div>

                    @if($session->agenda)
                        <div class="peer-divider"></div>
                        <div class="peer-field">
                            <label>Agenda</label>
                            <p class="peer-muted" style="white-space:pre-line;color:#33415C;">{{ $session->agenda }}</p>
                        </div>
                    @endif

                    @if($session->status === \App\Enums\Peer\SessionStatus::Cancelled)
                        <div class="peer-note peer-note--danger" style="margin-top:12px;">
                            This session was cancelled{{ $session->canceller?->name ? ' by '.$session->canceller->name : '' }}.
                            @if($session->cancellation_reason)
                                <div style="margin-top:5px;">Reason: {{ $session->cancellation_reason }}</div>
                            @endif
                        </div>
                    @endif

                    <div class="peer-divider"></div>

                    <div class="peer-field">
                        <label>Participants</label>
                        <div class="peer-list">
                            <div class="peer-list-item">
                                <div>
                                    <div class="peer-list-title">{{ $session->mentor?->peerProfile?->display_name ?? 'Mentor' }}</div>
                                    <div class="peer-list-meta">Mentor</div>
                                </div>
                                <span class="peer-pill peer-pill--gold">Mentor</span>
                            </div>
                            @foreach($menteeParticipants as $participant)
                                <div class="peer-list-item">
                                    <div>
                                        <div class="peer-list-title">{{ $participant->user?->peerProfile?->display_name ?? 'Mentee' }}</div>
                                        <div class="peer-list-meta">Mentee</div>
                                    </div>
                                    <span class="peer-pill peer-pill--info">Mentee</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="peer-form-actions">
                        @if($isMentor && $session->status === \App\Enums\Peer\SessionStatus::Scheduled)
                            <form method="POST" action="{{ route('peer.sessions.complete', $session) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="peer-btn peer-btn--gold peer-btn--small">Mark session complete</button>
                            </form>
                        @endif

                        @if(! $isMentor && $session->status === \App\Enums\Peer\SessionStatus::AwaitingConfirmation)
                            <form method="POST" action="{{ route('peer.sessions.confirm', $session) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="peer-btn peer-btn--gold peer-btn--small">Confirm session happened</button>
                            </form>
                        @endif

                        @if($session->status->isOpen())
                            <details style="flex:1;min-width:220px;">
                                <summary style="cursor:pointer;color:var(--danger);font-size:12px;font-weight:700;padding-top:8px;">Cancel session</summary>
                                <form method="POST" action="{{ route('peer.sessions.cancel', $session) }}" style="margin-top:8px;">
                                    @csrf
                                    @method('PATCH')
                                    <div class="peer-field">
                                        <label for="cancel_reason">Reason <span class="peer-label-note">(optional)</span></label>
                                        <input type="text" id="cancel_reason" name="reason" maxlength="1000" placeholder="Why is the session being cancelled?">
                                    </div>
                                    <button type="submit" class="peer-btn peer-btn--danger peer-btn--small" style="margin-top:8px;">Cancel session</button>
                                </form>
                            </details>
                        @endif
                    </div>

                    @if($session->status === \App\Enums\Peer\SessionStatus::AwaitingConfirmation)
                        <div class="peer-note peer-note--gold" style="margin-top:12px;">
                            The mentor marked this session complete. The mentee needs to confirm that it happened.
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card" id="messages">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Session messages</h2>
                        <p class="peer-card-sub">Moderated, in-platform communication. Do not share contact details.</p>
                    </div>
                    <span class="peer-muted">{{ $messages->count() }} message(s)</span>
                </div>
                <div class="peer-card-body">
                    @if($messages->isEmpty())
                        <div class="peer-empty">
                            <strong>No messages yet</strong>
                            Use this space to agree on what to cover and share explanations.
                        </div>
                    @else
                        <div class="peer-thread">
                            @foreach($messages as $message)
                                <article class="peer-message {{ $message->sender_id === auth()->id() ? 'peer-message--mine' : '' }}">
                                    <div class="peer-message-meta">
                                        <span>{{ $message->sender_id === auth()->id() ? 'You' : ($message->sender?->peerProfile?->display_name ?? 'Participant') }}</span>
                                        <span>{{ $message->created_at?->format('M j, g:i A') }}</span>
                                    </div>
                                    <div class="peer-message-body">{{ $message->body }}</div>

                                    @if($message->sender_id !== auth()->id())
                                        <details style="margin-top:7px;">
                                            <summary style="cursor:pointer;color:var(--muted);font-size:10.5px;font-weight:700;">Report message</summary>
                                            <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:8px;">
                                                @csrf
                                                <input type="hidden" name="reportable_type" value="message">
                                                <input type="hidden" name="reportable_id" value="{{ $message->id }}">
                                                <div class="peer-field">
                                                    <label for="msg_category_{{ $message->id }}">Reason</label>
                                                    <select id="msg_category_{{ $message->id }}" name="category" required>
                                                        @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                                            <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="peer-field">
                                                    <label for="msg_details_{{ $message->id }}">Details <span class="peer-label-note">(optional)</span></label>
                                                    <textarea id="msg_details_{{ $message->id }}" name="details" maxlength="2000" style="min-height:70px;"></textarea>
                                                </div>
                                                <button type="submit" class="peer-btn peer-btn--danger peer-btn--small">Send report</button>
                                            </form>
                                        </details>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if($canPost)
                        <form method="POST" action="{{ route('peer.sessions.messages.store', $session) }}" style="margin-top:16px;">
                            @csrf
                            <div class="peer-field">
                                <label for="body">Add a message</label>
                                <textarea id="body" name="body" maxlength="2000" required placeholder="Explain a concept, ask a question or agree on the next step.">{{ old('body') }}</textarea>
                                <span class="peer-help">No phone numbers, emails, social handles or external links.</span>
                                @error('body') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-form-actions">
                                <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Send message</button>
                            </div>
                        </form>
                    @else
                        <p class="peer-help" style="margin-top:14px;">This session is closed. Messages are read-only.</p>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Learning resources</h2>
                        <p class="peer-card-sub">Reference CalMathics material during or after the session.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    @if($session->resourceLinks->isEmpty())
                        <p class="peer-muted">No resources attached yet.</p>
                    @else
                        <div class="peer-list">
                            @foreach($session->resourceLinks as $link)
                                <div class="peer-list-item">
                                    <div>
                                        <div class="peer-list-title">{{ $link->resource?->title ?? 'Resource' }}</div>
                                        <div class="peer-list-meta">{{ $link->resource?->type?->label() }}{{ $link->resource?->subject ? ' · '.$link->resource->subject->name : '' }}</div>
                                    </div>
                                    @if($link->resource?->url)
                                        <a href="{{ $link->resource->url }}" class="peer-btn peer-btn--outline peer-btn--small" @if(str_starts_with((string) $link->resource->url, 'http')) target="_blank" rel="noopener" @endif>Open</a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($availableResources->isNotEmpty())
                        <form method="POST" action="{{ route('peer.sessions.resources.store', $session) }}" class="peer-form-grid" style="margin-top:14px;">
                            @csrf
                            <div class="peer-field peer-span-2">
                                <label for="resource_id">Attach a resource</label>
                                <select id="resource_id" name="resource_id" required>
                                    <option value="">Choose an approved resource</option>
                                    @foreach($availableResources as $resource)
                                        <option value="{{ $resource->id }}">{{ $resource->title }}{{ $resource->subject ? ' — '.$resource->subject->name : '' }}</option>
                                    @endforeach
                                </select>
                                @error('resource_id') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-form-actions peer-span-2">
                                <button type="submit" class="peer-btn peer-btn--outline peer-btn--small">Attach resource</button>
                            </div>
                        </form>
                    @endif
                </div>
            </section>

            @if($session->status === \App\Enums\Peer\SessionStatus::Completed)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Feedback</h2>
                            <p class="peer-card-sub">Feedback helps mentors improve and supports recognition.</p>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        @if($myFeedback)
                            <div class="peer-note">
                                <strong>Your feedback was recorded.</strong>
                                @if($myFeedback->rating)
                                    <div style="margin-top:5px;">Rating: {{ $myFeedback->rating }}/5</div>
                                @endif
                                @if($myFeedback->comments)
                                    <div style="margin-top:5px;">{{ $myFeedback->comments }}</div>
                                @endif
                            </div>
                        @else
                            <form method="POST" action="{{ route('peer.sessions.feedback.store', $session) }}">
                                @csrf
                                @if(! $isMentor)
                                    <div class="peer-field">
                                        <label for="rating">How helpful was this session?</label>
                                        <select id="rating" name="rating" required>
                                            <option value="">Choose a rating</option>
                                            @for($rating = 5; $rating >= 1; $rating--)
                                                <option value="{{ $rating }}" @selected((string) old('rating') === (string) $rating)>{{ $rating }} / 5</option>
                                            @endfor
                                        </select>
                                        @error('rating') <span class="peer-error">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div class="peer-field">
                                    <label class="peer-check" for="helpful">
                                        <input type="checkbox" id="helpful" name="helpful" value="1" @checked(old('helpful'))>
                                        <span>This session helped me understand the topic better.</span>
                                    </label>
                                </div>

                                <div class="peer-field">
                                    <label for="comments">Comments <span class="peer-label-note">(optional)</span></label>
                                    <textarea id="comments" name="comments" maxlength="1000" style="min-height:80px;" placeholder="What was useful? What could improve?">{{ old('comments') }}</textarea>
                                    @error('comments') <span class="peer-error">{{ $message }}</span> @enderror
                                </div>

                                <div class="peer-form-actions">
                                    <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Submit feedback</button>
                                </div>
                            </form>
                        @endif

                        @if($session->feedback->isNotEmpty())
                            <div class="peer-divider"></div>
                            <div class="peer-list">
                                @foreach($session->feedback as $feedback)
                                    <div class="peer-list-item">
                                        <div>
                                            <div class="peer-list-title">{{ $feedback->author?->peerProfile?->display_name ?? 'Participant' }} · {{ $feedback->role?->label() }}</div>
                                            @if($feedback->comments)
                                                <div class="peer-list-meta" style="white-space:pre-line;">{{ $feedback->comments }}</div>
                                            @endif
                                        </div>
                                        @if($feedback->rating)
                                            <span class="peer-pill peer-pill--gold">{{ $feedback->rating }}/5</span>
                                        @else
                                            <span class="peer-pill">Feedback</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Session details</h2>
                </div>
                <div class="peer-card-body">
                    <dl class="peer-kv">
                        <div class="peer-kv-row">
                            <dt>Status</dt>
                            <dd><span class="peer-pill peer-pill--{{ $session->status->tone() }}">{{ $session->status->label() }}</span></dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Date</dt>
                            <dd>{{ $session->scheduled_start_at?->format('M j, Y') }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Time</dt>
                            <dd>{{ $session->scheduled_start_at?->format('g:i A') }} – {{ $session->scheduled_end_at?->format('g:i A') }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Duration</dt>
                            <dd>{{ $session->duration_minutes }} minutes</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Format</dt>
                            <dd>{{ $session->format?->label() ?? 'One-to-one' }}</dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>Your role</dt>
                            <dd>{{ $role?->label() ?? 'Participant' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Safety</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Sessions are moderated. Never share phone numbers, email addresses, social handles or home addresses. Report anything unsafe.</p>
                    <details style="margin-top:12px;">
                        <summary style="cursor:pointer;color:var(--danger);font-size:12px;font-weight:700;">Report this session</summary>
                        <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:10px;">
                            @csrf
                            <input type="hidden" name="reportable_type" value="session">
                            <input type="hidden" name="reportable_id" value="{{ $session->id }}">
                            <div class="peer-field">
                                <label for="session_report_category">Reason</label>
                                <select id="session_report_category" name="category" required>
                                    @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                        <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="peer-field">
                                <label for="session_report_details">Details <span class="peer-label-note">(optional)</span></label>
                                <textarea id="session_report_details" name="details" maxlength="2000" style="min-height:80px;"></textarea>
                            </div>
                            <button type="submit" class="peer-btn peer-btn--danger peer-btn--small peer-btn--block">Send report</button>
                        </form>
                    </details>
                    <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block" style="margin-top:12px;">Safety &amp; conduct</a>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
