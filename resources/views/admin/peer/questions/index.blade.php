@extends('layouts.admin')

@section('title', 'Peer Learning Public Discussions')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Public discussions</div>
            <h1 class="admin-title">Discussions and answers</h1>
            <p class="admin-subtitle">Monitor public questions, answers and ratings. Hidden content is removed from student view but kept for moderation records.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Discussion queue</h2>
            <span class="admin-muted">{{ $questions->total() }} post(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.questions.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Post text">
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        @foreach(\App\Enums\Peer\QuestionStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Public posts</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Post</th>
                        <th>Student</th>
                        <th>Type</th>
                        <th>Replies</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $question)
                        <tr>
                            <td>
                                <strong>{{ $question->title }}</strong><br>
                                <span class="admin-muted">{{ \Illuminate\Support\Str::limit($question->body ?: 'Picture only', 80) }}</span>
                                @if($question->image_path) <span class="admin-badge admin-badge--info">Picture</span> @endif
                            </td>
                            <td>{{ $question->user?->peerProfile?->display_name ?? $question->user?->name ?? '—' }}</td>
                            <td>{{ $question->type?->label() ?? 'Question' }}</td>
                            <td>{{ $question->answers_count }}</td>
                            <td><span class="admin-badge admin-badge--{{ $question->status->tone() === 'success' ? 'success' : ($question->status->tone() === 'danger' ? 'danger' : 'info') }}">{{ $question->status->label() }}</span></td>
                            <td>{{ $question->created_at?->format('M j, Y') }}</td>
                            <td><a href="{{ route('admin.peer.questions.show', $question) }}" class="admin-row-link">Review</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">No posts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $questions->links() }}</div>
        </div>
    </section>
</div>
@endsection
