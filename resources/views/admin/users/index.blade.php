@extends('layouts.admin')

@section('title', 'Registered Users')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">CalMathics Admin</div>
            <h1 class="admin-title">Registered Users</h1>
            <p class="admin-subtitle">Search students, check verification and review learning activity.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter users</h2>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name, phone or email">
                </div>

                <div class="admin-field">
                    <label for="country">Country</label>
                    <select id="country" name="country">
                        <option value="">All countries</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-field">
                    <label for="verified">Status</label>
                    <select id="verified" name="verified">
                        <option value="">All</option>
                        <option value="yes" {{ request('verified') == 'yes' ? 'selected' : '' }}>Verified</option>
                        <option value="no" {{ request('verified') == 'no' ? 'selected' : '' }}>Not verified</option>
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
            <h2 class="admin-card-title">Users</h2>
            <span class="admin-muted">{{ $users->total() }} user(s)</span>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Contact</th>
                        <th>Country</th>
                        <th>Source</th>
                        <th>Status</th>
                        <th>AI Tutor</th>
                        <th>Games</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong><br>
                                <span class="admin-muted">{{ $user->role }}</span>
                            </td>
                            <td>
                                @if($user->phone)
                                    {{ $user->dial_code }}{{ $user->phone }}<br>
                                @endif
                                @if($user->email)
                                    <span class="admin-muted">{{ $user->email }}</span>
                                @endif
                            </td>
                            <td>{{ $user->country_code ?? '-' }}</td>
                            <td>
                                @if($user->registration_source === 'qr')
                                    <span class="admin-badge admin-badge--info">QR Code</span>
                                @else
                                    <span class="admin-muted">Direct</span>
                                @endif
                            </td>
                            <td>
                                @if($user->phone_verified_at)
                                    <span class="admin-badge admin-badge--success">Verified</span>
                                @else
                                    <span class="admin-badge admin-badge--warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $user->ai_tutor_count }}</td>
                            <td>{{ $user->games_count }}</td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.users.show', $user) }}" class="admin-row-link">View details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="admin-empty">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <nav class="admin-pagination" aria-label="User pagination">
                @if($users->onFirstPage())
                    <span class="is-disabled">&larr;</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" rel="prev">&larr;</a>
                @endif

                @foreach($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                    @if($page === $users->currentPage())
                        <span class="is-current">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" rel="next">&rarr;</a>
                @else
                    <span class="is-disabled">&rarr;</span>
                @endif
            </nav>
        @endif
    </section>
</div>
@endsection
