@extends('layouts.admin')

@section('title', 'Peer Learning Session')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Session #{{ $session->id }}</div>
            <h1 class="admin-title">{{ $session->title }}</h1>
            <p class="admin-subtitle">{{ $session->subject?->name }} &middot; {{ $session->scheduled_start_at?->format('M j, Y g:i A') }} &middot; {{ $session->duration_minutes }} minutes</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.sessions.index') }}" class="admin-btn admin-btn--outline">Back to sessions</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Session details</h2>
                <span class="admin-badge admin-badge--{{ $session->status->tone() === 'success' ? 'success' : ($session->status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $session->status->label() }}</span>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-detail">
                        <div class="admin-detail-label">Mentor</div>
                        <div class="admin-detail-value">{{ $session->mentor?->peerProfile?->display_name ?? $session->mentor?->name }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Format</div>
                        <div class="admin-detail-value">{{ $session->format?->label() ?? 'One-to-one' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Start</div>
                        <div class="admin-detail-value">{{ $session->scheduled_start_at?->format('M j, Y g:i A') }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">End</div>
                        <div class="admin-detail-value">{{ $session->scheduled_end_at?->format('M j, Y g:i A') }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Mentor confirmed</div>
                        <div class="admin-detail-value">{{ $session->mentor_confirmed_at?->format('M j, Y g:i A') ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Mentee confirmed</div>
                        <div class="admin-detail-value">{{ $session->mentee_confirmed_at?->format('M j, Y g:i A') ?? '—' }}</div>
                    </div>
                </div>

                @if($session->agenda)
                    <div class="admin-mini-title" style="margin-top:16px;">Agenda</div>
                    <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $session->agenda }}</p>
                @endif

                @if($session->cancellation_reason)
                    <div class="admin-note" style="margin-top:16px;"><strong>Cancellation:</strong> {{ $session->cancellation_reason }}</div>
                @endif
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Participants</h2>
            </div>
            <div class="admin-card-body">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Participant</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Attended</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($session->participants as $participant)
                                <tr>
                                    <td>
                                        <strong>{{ $participant->user?->peerProfile?->display_name ?? $participant->user?->name }}</strong><br>
                                        <span class="admin-muted">&#64;{{ $participant->user?->peerProfile?->handle ?? '—' }}</span>
                                    </td>
                                    <td>{{ $participant->role?->label() }}</td>
                                    <td>{{ $participant->joined_at?->format('M j, g:i A') ?? '—' }}</td>
                                    <td>{{ $participant->attended ? 'Yes' : 'No' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Moderated messages</h2>
            <span class="admin-muted">{{ $session->messages->count() }} message(s)</span>
        </div>
        <div class="admin-card-body">
            @if($session->messages->isEmpty())
                <div class="admin-empty">No messages in this session.</div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Sender</th>
                                <th>Message</th>
                                <th>Sent</th>
                                <th>Status</th>
                                <th>Moderate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($session->messages as $message)
                                <tr>
                                    <td>{{ $message->sender?->peerProfile?->display_name ?? $message->sender?->name }}</td>
                                    <td style="max-width:480px;white-space:pre-line;">{{ $message->body }}</td>
                                    <td>{{ $message->created_at?->format('M j, g:i A') }}</td>
                                    <td>
                                        @if($message->isVisible())
                                            <span class="admin-badge admin-badge--success">Visible</span>
                                        @else
                                            <span class="admin-badge admin-badge--danger">Hidden</span><br>
                                            <span class="admin-muted">{{ $message->hidden_at?->format('M j, g:i A') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($message->isVisible())
                                            <form method="POST" action="{{ route('admin.peer.sessions.messages.hide', [$session, $message]) }}" class="admin-inline-form">
                                                @csrf
                                                @method('PATCH')
                                                <div class="admin-field">
                                                    <label for="reason_{{ $message->id }}">Reason</label>
                                                    <input type="text" id="reason_{{ $message->id }}" name="reason" maxlength="1000" required>
                                                </div>
                                                <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Hide</button>
                                            </form>
                                        @else
                                            <span class="admin-muted">Hidden by {{ $message->hider?->name ?? 'moderator' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Feedback</h2>
        </div>
        <div class="admin-card-body">
            @if($session->feedback->isEmpty())
                <div class="admin-empty">No feedback recorded.</div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Author</th>
                                <th>Role</th>
                                <th>Rating</th>
                                <th>Helpful</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($session->feedback as $feedback)
                                <tr>
                                    <td>{{ $feedback->author?->peerProfile?->display_name ?? $feedback->author?->name }}</td>
                                    <td>{{ $feedback->role?->label() }}</td>
                                    <td>{{ $feedback->rating ? $feedback->rating.'/5' : '—' }}</td>
                                    <td>{{ $feedback->helpful ? 'Yes' : ($feedback->helpful === false ? 'No' : '—') }}</td>
                                    <td class="admin-muted">{{ $feedback->comments ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
