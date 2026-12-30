@extends('layouts.admin')

@section('title', 'Peer Learning Report')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Report #{{ $report->id }}</div>
            <h1 class="admin-title">{{ $report->category->label() }}</h1>
            <p class="admin-subtitle">Submitted {{ $report->created_at?->format('M j, Y g:i A') }} &middot; priority {{ $report->priority->label() }} &middot; status {{ $report->status->label() }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.reports.index') }}" class="admin-btn admin-btn--outline">Back to reports</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Report details</h2>
                <span class="admin-badge admin-badge--{{ $report->priority->tone() === 'danger' ? 'danger' : 'neutral' }}">{{ $report->priority->label() }}</span>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-detail">
                        <div class="admin-detail-label">Reporter</div>
                        <div class="admin-detail-value">{{ $report->reporter?->name ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Reported user</div>
                        <div class="admin-detail-value">{{ $report->reportedUser?->name ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Target type</div>
                        <div class="admin-detail-value">{{ class_basename($report->reportable_type ?? '—') }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Status</div>
                        <div class="admin-detail-value">{{ $report->status->label() }}</div>
                    </div>
                </div>

                <div class="admin-mini-title" style="margin-top:16px;">Student details</div>
                <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $report->details ?: 'No additional details were provided.' }}</p>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Reported content</h2>
            </div>
            <div class="admin-card-body">
                @if($report->reportable instanceof \App\Models\User)
                    <div class="admin-note">
                        <strong>{{ $report->reportable->name }}</strong><br>
                        Role: {{ $report->reportable->role }}<br>
                        Phone: {{ $report->reportable->phone ? $report->reportable->dial_code.$report->reportable->phone : '—' }}
                    </div>
                @elseif($report->reportable instanceof \App\Models\Peer\MentoringSession)
                    <div class="admin-note">
                        <strong>{{ $report->reportable->title }}</strong><br>
                        {{ $report->reportable->subject?->name }} &middot; {{ $report->reportable->scheduled_start_at?->format('M j, Y g:i A') }}
                    </div>
                    <a href="{{ route('admin.peer.sessions.show', $report->reportable) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open session</a>
                @elseif($report->reportable instanceof \App\Models\Peer\SessionMessage)
                    <div class="admin-note">
                        <strong>Message from {{ $report->reportable->sender?->peerProfile?->display_name ?? $report->reportable->sender?->name }}</strong>
                        <p style="margin-top:8px;white-space:pre-line;">{{ $report->reportable->body }}</p>
                        @if(! $report->reportable->isVisible())
                            <div class="admin-badge admin-badge--danger" style="margin-top:8px;">Already hidden</div>
                        @endif
                    </div>
                    @if($report->reportable->session)
                        <a href="{{ route('admin.peer.sessions.show', $report->reportable->session) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open session</a>
                    @endif
                @elseif($report->reportable instanceof \App\Models\Peer\StudyGroup)
                    <div class="admin-note">
                        <strong>{{ $report->reportable->name }}</strong><br>
                        {{ $report->reportable->subject?->name }} · {{ $report->reportable->status?->label() }}
                    </div>
                    <a href="{{ route('admin.peer.groups.show', $report->reportable) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open study group</a>
                @elseif($report->reportable instanceof \App\Models\Peer\StudyGroupPost)
                    <div class="admin-note">
                        <strong>Post in {{ $report->reportable->group?->name }}</strong>
                        <p style="margin-top:8px;white-space:pre-line;">{{ $report->reportable->body }}</p>
                        @if(! $report->reportable->isVisible())
                            <div class="admin-badge admin-badge--danger" style="margin-top:8px;">Already hidden</div>
                        @endif
                    </div>
                    @if($report->reportable->group)
                        <a href="{{ route('admin.peer.groups.show', $report->reportable->group) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open group</a>
                    @endif
                @elseif($report->reportable instanceof \App\Models\Peer\Question)
                    <div class="admin-note">
                        <strong>{{ $report->reportable->title }}</strong>
                        <p style="margin-top:8px;white-space:pre-line;">{{ $report->reportable->body }}</p>
                        @if($report->reportable->image_path)
                            <img src="{{ $report->reportable->imageUrl() }}" alt="Reported picture" style="display:block;width:100%;max-height:260px;object-fit:cover;border-radius:8px;margin-top:10px;">
                        @endif
                    </div>
                    <a href="{{ route('admin.peer.questions.show', $report->reportable) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open discussion</a>
                @elseif($report->reportable instanceof \App\Models\Peer\Answer)
                    <div class="admin-note">
                        <strong>Answer by {{ $report->reportable->user?->peerProfile?->display_name ?? $report->reportable->user?->name }}</strong>
                        <p style="margin-top:8px;white-space:pre-line;">{{ $report->reportable->body }}</p>
                    </div>
                    @if($report->reportable->question)
                        <a href="{{ route('admin.peer.questions.show', $report->reportable->question) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open question</a>
                    @endif
                @elseif($report->reportable instanceof \App\Models\Peer\Comment)
                    <div class="admin-note">
                        <strong>Comment by {{ $report->reportable->user?->peerProfile?->display_name ?? $report->reportable->user?->name }}</strong>
                        <p style="margin-top:8px;white-space:pre-line;">{{ $report->reportable->body }}</p>
                        @if(! $report->reportable->isVisible())
                            <div class="admin-badge admin-badge--danger" style="margin-top:8px;">Already hidden</div>
                        @endif
                    </div>
                    @if($report->reportable->commentable instanceof \App\Models\Peer\StudyGroupPost)
                        <a href="{{ route('admin.peer.groups.show', $report->reportable->commentable->group) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open group</a>
                    @elseif($report->reportable->commentable instanceof \App\Models\Peer\Answer)
                        <a href="{{ route('admin.peer.questions.show', $report->reportable->commentable->question) }}" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:12px;">Open question</a>
                    @endif
                @else
                    <div class="admin-empty">The reported content is no longer available.</div>
                @endif
            </div>
        </section>
    </div>

    @if($report->status->isOpen())
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Resolve report</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.peer.reports.resolve', $report) }}">
                    @csrf
                    @method('PATCH')
                    <div class="admin-detail-grid">
                        <div class="admin-field">
                            <label for="decision">Decision</label>
                            <select id="decision" name="decision" required>
                                <option value="resolved">Resolved — action taken</option>
                                <option value="dismissed">Dismissed — no action</option>
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="notes">Resolution notes</label>
                            <textarea id="notes" name="notes" maxlength="2000" style="min-height:90px;" placeholder="What did you check and what action was taken?"></textarea>
                        </div>
                    </div>
                    <div class="admin-actions-row">
                        <button type="submit" class="admin-btn admin-btn--primary">Close report</button>
                        <a href="{{ route('admin.peer.reports.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
                    </div>
                </form>

                @if($report->resolved_by)
                    <div class="admin-note" style="margin-top:16px;">
                        Last reviewed by {{ $report->resolver?->name ?? 'administrator' }}
                        @if($report->resolved_at)
                            on {{ $report->resolved_at->format('M j, Y g:i A') }}
                        @endif
                    </div>
                @endif
            </div>
        </section>
    @else
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Resolution</h2>
            </div>
            <div class="admin-card-body">
                <p class="admin-muted">{{ $report->resolution_notes ?: 'No resolution notes recorded.' }}</p>
                <p class="admin-muted" style="margin-top:6px;">Closed by {{ $report->resolver?->name ?? 'administrator' }} {{ $report->resolved_at?->format('M j, Y g:i A') }}.</p>
            </div>
        </section>
    @endif
</div>
@endsection
