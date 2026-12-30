@extends('layouts.admin')

@section('title', 'Peer Learning Resources')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Learning resources</div>
            <h1 class="admin-title">Learning resources</h1>
            <p class="admin-subtitle">Only approved and active resources appear to students and can be attached to mentoring sessions.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.resources.create') }}" class="admin-btn admin-btn--primary">Add resource</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Resources</h2>
            <span class="admin-muted">{{ $resources->total() }} resource(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.resources.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="subject_id">Subject</label>
                    <select id="subject_id" name="subject_id">
                        <option value="">All subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((string) request('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All</option>
                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending approval</option>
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
            <h2 class="admin-card-title">Resource library</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Resource</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>URL</th>
                        <th>Approved</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resources as $resource)
                        <tr>
                            <td><strong>{{ $resource->title }}</strong><br><span class="admin-muted">{{ \Illuminate\Support\Str::limit($resource->description ?? '', 90) }}</span></td>
                            <td>{{ $resource->type?->label() }}</td>
                            <td>{{ $resource->subject?->name ?? 'All subjects' }}</td>
                            <td><span class="admin-muted" style="overflow-wrap:anywhere;">{{ \Illuminate\Support\Str::limit($resource->url ?? '—', 45) }}</span></td>
                            <td><span class="admin-badge admin-badge--{{ $resource->is_approved ? 'success' : 'warning' }}">{{ $resource->is_approved ? 'Approved' : 'Pending' }}</span></td>
                            <td><span class="admin-badge admin-badge--{{ $resource->is_active ? 'success' : 'neutral' }}">{{ $resource->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.peer.resources.edit', $resource) }}" class="admin-btn admin-btn--outline admin-btn--small">Edit</a>
                                    <form method="POST" action="{{ route('admin.peer.resources.toggle', $resource) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="approved">
                                        <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $resource->is_approved ? 'Unapprove' : 'Approve' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.peer.resources.toggle', $resource) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="active">
                                        <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $resource->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">No resources yet. Add a CalMathics textbook section, calculator guide, AI prompt or game link.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $resources->links() }}</div>
        </div>
    </section>
</div>
@endsection
