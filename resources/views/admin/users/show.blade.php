@extends('layouts.admin')

@section('title', $user->name)

@section('content')
<div class="admin-page">
    <div class="admin-back">
        <a href="{{ route('admin.users.index') }}" class="admin-btn admin-btn--outline">&larr; Back to users</a>
    </div>

    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">User profile</div>
            <h1 class="admin-title">{{ $user->name }}</h1>
            <p class="admin-subtitle">Account details and recent learning activity.</p>
        </div>
        <div class="admin-actions">
            @if($user->phone_verified_at)
                <span class="admin-badge admin-badge--success">Verified</span>
            @else
                <span class="admin-badge admin-badge--warning">Not verified</span>
            @endif
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Account details</h2>
        </div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail">
                    <div class="admin-detail-label">Role</div>
                    <div class="admin-detail-value">{{ $user->role }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Email</div>
                    <div class="admin-detail-value">{{ $user->email ?? '-' }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Phone</div>
                    <div class="admin-detail-value">{{ $user->dial_code }}{{ $user->phone ?? '-' }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Country</div>
                    <div class="admin-detail-value">{{ $user->country_code ?? '-' }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Source</div>
                    <div class="admin-detail-value">{{ $user->registration_source }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Registered</div>
                    <div class="admin-detail-value">{{ $user->created_at->format('M d, Y H:i') }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Last login</div>
                    <div class="admin-detail-value">{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : '-' }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Last activity</div>
                    <div class="admin-detail-value">{{ $user->last_activity_at ? $user->last_activity_at->format('M d, Y H:i') : '-' }}</div>
                </div>
            </div>
        </div>
    </section>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">AI Tutor Uses</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ $user->ai_tutor_count }}</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Game Uses</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ $user->game_count ?? 0 }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Total Activities</div>
            <div class="admin-stat-value">{{ $user->ai_tutor_count + ($user->game_count ?? 0) }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Status</div>
            <div class="admin-stat-value" style="font-size: 16px; margin-top: 10px;">
                @if($user->phone_verified_at)
                    <span class="admin-badge admin-badge--success">Verified</span>
                @else
                    <span class="admin-badge admin-badge--warning">Not verified</span>
                @endif
            </div>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Recent activity</h2>
            <span class="admin-muted">{{ $recentUsage->count() }} record(s)</span>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>Action</th>
                        <th>Route</th>
                        <th>IP Address</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsage as $log)
                        <tr>
                            <td>
                                @if($log->feature === 'ai_tutor')
                                    <span class="admin-badge admin-badge--info">AI Tutor</span>
                                @else
                                    <span class="admin-badge admin-badge--warning">Games</span>
                                @endif
                            </td>
                            <td>{{ $log->action ?? '-' }}</td>
                            <td class="admin-muted">{{ $log->route }}</td>
                            <td class="admin-muted">{{ $log->ip_address }}</td>
                            <td>{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-empty">No activity yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
