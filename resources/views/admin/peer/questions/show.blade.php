@extends('layouts.admin')

@section('title', 'Peer Learning Discussion')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; {{ $question->type?->label() ?? 'Post' }} #{{ $question->id }}</div>
            <h1 class="admin-title">{{ $question->title }}</h1>
            <p class="admin-subtitle">{{ $question->type?->label() }} &middot; {{ $question->user?->peerProfile?->display_name ?? $question->user?->name }} &middot; {{ $question->created_at?->format('M j, Y g:i A') }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.questions.index') }}" class="admin-btn admin-btn--outline">Back to questions</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Post</h2>
                <span class="admin-badge admin-badge--{{ $question->status->tone() === 'success' ? 'success' : ($question->status->tone() === 'danger' ? 'danger' : 'info') }}">{{ $question->status->label() }}</span>
            </div>
            <div class="admin-card-body">
                @if(filled($question->body))
                    <p class="admin-muted" style="white-space:pre-line;font-size:13.5px;line-height:1.75;">{{ $question->body }}</p>
                @endif
                @if($question->image_path)
                    <img src="{{ $question->imageUrl() }}" alt="Picture shared in a public discussion" style="display:block;width:100%;max-height:360px;object-fit:cover;border-radius:10px;margin-top:12px;border:1px solid var(--line);">
                @endif
                <div class="admin-muted" style="margin-top:12px;">{{ $question->views_count }} view(s) &middot; {{ $question->answers_count }} {{ strtolower($question->type?->answersLabel() ?? 'answers') }}</div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Moderate question</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.peer.questions.moderate', $question) }}">
                    @csrf
                    @method('PATCH')
                    <div class="admin-field">
                        <label for="decision">Decision</label>
                        <select id="decision" name="decision" required>
                            <option value="show">Show / restore</option>
                            <option value="hide">Hide from students</option>
                            <option value="close">Close to new answers</option>
                            <option value="open">Reopen</option>
                        </select>
                    </div>
                    <div class="admin-field" style="margin-top:10px;">
                        <label for="reason">Reason</label>
                        <input type="text" id="reason" name="reason" maxlength="1000">
                    </div>
                    <div class="admin-actions-row">
                        <button type="submit" class="admin-btn admin-btn--primary">Apply decision</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Replies</h2>
            <span class="admin-muted">{{ $question->answers->count() }} {{ strtolower($question->type?->answersLabel() ?? 'answers') }}</span>
        </div>
        <div class="admin-card-body">
            @if($question->answers->isEmpty())
                <div class="admin-empty">No answers yet.</div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Author</th>
                                <th>Answer</th>
                                <th>Status</th>
                                <th>Helpful</th>
                                <th>Moderate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($question->answers as $answer)
                                <tr>
                                    <td>
                                        {{ $answer->user?->peerProfile?->display_name ?? $answer->user?->name }}<br>
                                        @if($answer->is_accepted)<span class="admin-badge admin-badge--success">Accepted</span>@endif
                                    </td>
                                    <td style="max-width:560px;">
                                        <div style="white-space:pre-line;">{{ $answer->body }}</div>
                                        @if($answer->comments->isNotEmpty())
                                            <div class="admin-muted" style="margin-top:8px;font-size:11px;text-transform:uppercase;letter-spacing:0.06em;">Comments</div>
                                            @foreach($answer->comments as $comment)
                                                <div class="admin-muted" style="margin-top:6px;white-space:pre-line;">
                                                    <strong>{{ $comment->user?->peerProfile?->display_name ?? $comment->user?->name }}:</strong> {{ $comment->body }}
                                                    @if(! $comment->isVisible())<span class="admin-badge admin-badge--danger">Hidden</span>@endif
                                                    <form method="POST" action="{{ route('admin.peer.comments.moderate', $comment) }}" class="admin-inline-form" style="margin-top:4px;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="action" value="{{ $comment->isVisible() ? 'hide' : 'show' }}">
                                                        <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $comment->isVisible() ? 'Hide comment' : 'Show comment' }}</button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td><span class="admin-badge admin-badge--{{ $answer->isVisible() ? 'success' : 'danger' }}">{{ $answer->isVisible() ? 'Visible' : 'Hidden' }}</span></td>
                                    <td>{{ $answer->helpful_count }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.peer.questions.answers.moderate', [$question, $answer]) }}" class="admin-inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="{{ $answer->isVisible() ? 'hide' : 'show' }}">
                                            <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $answer->isVisible() ? 'Hide answer' : 'Show answer' }}</button>
                                        </form>
                                    </td>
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
