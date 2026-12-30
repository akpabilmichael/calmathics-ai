@extends('layouts.admin')

@section('title', 'Peer Learning')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">CalMathics Peer Learning</div>
            <h1 class="admin-title">Peer Learning administration</h1>
            <p class="admin-subtitle">Manage students, mentoring, public discussions, moderation, recognition and the school and subject catalogs.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('peer.landing') }}" class="admin-btn admin-btn--outline" target="_blank" rel="noopener">View public page</a>
            <a href="{{ route('admin.peer.schools.create') }}" class="admin-btn admin-btn--primary">Add school</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Participation profiles</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ number_format($totalProfiles) }}</div>
            <div class="admin-stat-note">{{ number_format($activeProfiles) }} active</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Approved mentors</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ number_format($approvedMentors) }}</div>
            <div class="admin-stat-note">Approved to mentor</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Schools in directory</div>
            <div class="admin-stat-value">{{ number_format($totalSchools) }}</div>
            <div class="admin-stat-note">Active school entries</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Active subjects</div>
            <div class="admin-stat-value">{{ number_format($activeSubjects) }}</div>
            <div class="admin-stat-note">Managed in the catalog</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Pending school requests</div>
            <div class="admin-stat-value">{{ number_format($pendingSchoolRequests) }}</div>
            <div class="admin-stat-note">Awaiting review</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Pending verifications</div>
            <div class="admin-stat-value">{{ number_format($pendingVerifications) }}</div>
            <div class="admin-stat-note">School documents to check</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Mentor applications</div>
            <div class="admin-stat-value">{{ number_format($pendingMentorApplications) }}</div>
            <div class="admin-stat-note">Open applications</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Upcoming sessions</div>
            <div class="admin-stat-value">{{ number_format($upcomingSessions) }}</div>
            <div class="admin-stat-note">Scheduled or awaiting confirmation</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Open reports</div>
            <div class="admin-stat-value">{{ number_format($openReports) }}</div>
            <div class="admin-stat-note">Safety and moderation queue</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Public discussions</div>
            <div class="admin-stat-value">{{ number_format($totalQuestions) }}</div>
            <div class="admin-stat-note">Visible questions</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Learning resources</div>
            <div class="admin-stat-value">{{ number_format($totalResources) }}</div>
            <div class="admin-stat-note">Approved and active</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Points awarded</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ number_format($pointsAwarded) }}</div>
            <div class="admin-stat-note">Current student balances</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Certificates issued</div>
            <div class="admin-stat-value">{{ number_format($certificatesIssued) }}</div>
            <div class="admin-stat-note">Valid, verifiable certificates</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Restricted accounts</div>
            <div class="admin-stat-value">{{ number_format($restrictedProfiles) }}</div>
            <div class="admin-stat-note">Restricted or suspended</div>
        </div>
    </div>

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Mentor applications</h2>
                <a href="{{ route('admin.peer.applications.index') }}" class="admin-card-link">Review all</a>
            </div>
            <div class="admin-card-body">
                @if($recentApplications->isEmpty())
                    <div class="admin-empty">No open mentor applications.</div>
                @else
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Subjects</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApplications as $application)
                                    <tr>
                                        <td>
                                            <strong>{{ $application->profile?->display_name ?? $application->user?->name }}</strong><br>
                                            <span class="admin-muted">{{ $application->user?->name }}</span>
                                        </td>
                                        <td>{{ $application->subjects->pluck('subject.name')->filter()->implode(', ') }}</td>
                                        <td><span class="admin-badge admin-badge--warning">{{ $application->status->label() }}</span></td>
                                        <td><a href="{{ route('admin.peer.applications.show', $application) }}" class="admin-row-link">Review</a></td>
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
                <h2 class="admin-card-title">Open reports</h2>
                <a href="{{ route('admin.peer.reports.index') }}" class="admin-card-link">Open queue</a>
            </div>
            <div class="admin-card-body">
                @if($recentReports->isEmpty())
                    <div class="admin-empty">No open Peer Learning reports.</div>
                @else
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Reported user</th>
                                    <th>Priority</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentReports as $report)
                                    <tr>
                                        <td>{{ $report->category->label() }}</td>
                                        <td>{{ $report->reportedUser?->name ?? '—' }}</td>
                                        <td><span class="admin-badge admin-badge--{{ $report->priority->tone() === 'danger' ? 'danger' : 'neutral' }}">{{ $report->priority->label() }}</span></td>
                                        <td><a href="{{ route('admin.peer.reports.show', $report) }}" class="admin-row-link">Review</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">School requests</h2>
                <a href="{{ route('admin.peer.school-requests.index') }}" class="admin-card-link">Review all</a>
            </div>
            <div class="admin-card-body">
                @if($recentSchoolRequests->isEmpty())
                    <div class="admin-empty">No pending school requests.</div>
                @else
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>School</th>
                                    <th>Region</th>
                                    <th>Requested by</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentSchoolRequests as $schoolRequest)
                                    <tr>
                                        <td><strong>{{ $schoolRequest->proposed_name }}</strong></td>
                                        <td>{{ $schoolRequest->region?->name ?? '—' }}</td>
                                        <td>{{ $schoolRequest->user?->name ?? '—' }}</td>
                                        <td>{{ $schoolRequest->created_at?->format('M j, Y') }}</td>
                                        <td><a href="{{ route('admin.peer.school-requests.index') }}" class="admin-row-link">Review</a></td>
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
                <h2 class="admin-card-title">School verification queue</h2>
                <a href="{{ route('admin.peer.verifications.index') }}" class="admin-card-link">Open queue</a>
            </div>
            <div class="admin-card-body">
                @if($recentVerifications->isEmpty())
                    <div class="admin-empty">No school documents are waiting for review.</div>
                @else
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>School</th>
                                    <th>Submitted</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentVerifications as $verification)
                                    <tr>
                                        <td>
                                            <strong>{{ $verification->profile?->display_name ?? $verification->user?->name }}</strong><br>
                                            <span class="admin-muted">&#64;{{ $verification->profile?->handle ?? '—' }}</span>
                                        </td>
                                        <td>{{ $verification->school?->name ?? '—' }}</td>
                                        <td>{{ $verification->created_at?->format('M j, Y') }}</td>
                                        <td><a href="{{ route('admin.peer.verifications.index') }}" class="admin-row-link">Review</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Recent Peer Learning profiles</h2>
            <span class="admin-muted">{{ number_format($totalProfiles) }} total</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>School</th>
                        <th>Region</th>
                        <th>Level</th>
                        <th>Participation</th>
                        <th>School status</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProfiles as $profile)
                        <tr>
                            <td>
                                <strong>{{ $profile->display_name }}</strong><br>
                                <span class="admin-muted">&#64;{{ $profile->handle }} &middot; {{ $profile->user?->name }}</span>
                            </td>
                            <td>{{ $profile->school?->name ?? 'Not linked' }}</td>
                            <td>{{ $profile->region?->name ?? '—' }}</td>
                            <td>{{ $profile->shs_level?->label() ?? ($profile->isTeacherSupporter() ? 'Teacher supporter' : '—') }}</td>
                            <td><span class="admin-badge admin-badge--{{ $profile->participation_status->tone() === 'success' ? 'success' : ($profile->participation_status->tone() === 'danger' ? 'danger' : ($profile->participation_status->tone() === 'warning' ? 'warning' : 'neutral')) }}">{{ $profile->participation_status->label() }}</span></td>
                            <td><span class="admin-badge admin-badge--{{ $profile->school_verification_status->tone() === 'success' ? 'success' : ($profile->school_verification_status->tone() === 'danger' ? 'danger' : ($profile->school_verification_status->tone() === 'warning' ? 'warning' : 'neutral')) }}">{{ $profile->school_verification_status->label() }}</span></td>
                            <td>{{ $profile->created_at?->format('M j, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">No Peer Learning profiles yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Quick actions</h2>
        </div>
        <div class="admin-card-body">
            <div class="admin-actions">
                <a href="{{ route('admin.peer.students.index') }}" class="admin-btn admin-btn--outline">Students &amp; mentors</a>
                <a href="{{ route('admin.peer.applications.index') }}" class="admin-btn admin-btn--outline">Mentor applications</a>
                <a href="{{ route('admin.peer.mentors.index') }}" class="admin-btn admin-btn--outline">Manage mentors</a>
                <a href="{{ route('admin.peer.sessions.index') }}" class="admin-btn admin-btn--outline">Monitor sessions</a>
                <a href="{{ route('admin.peer.reports.index') }}" class="admin-btn admin-btn--outline">Reports queue</a>
                <a href="{{ route('admin.peer.questions.index') }}" class="admin-btn admin-btn--outline">Public discussions</a>
                <a href="{{ route('admin.peer.resources.index') }}" class="admin-btn admin-btn--outline">Learning resources</a>
                <a href="{{ route('admin.peer.schools.index') }}" class="admin-btn admin-btn--outline">Manage schools</a>
                <a href="{{ route('admin.peer.school-requests.index') }}" class="admin-btn admin-btn--outline">Review school requests</a>
                <a href="{{ route('admin.peer.verifications.index') }}" class="admin-btn admin-btn--outline">Review verifications</a>
                <a href="{{ route('admin.peer.catalog.index') }}" class="admin-btn admin-btn--outline">Manage subjects &amp; programmes</a>
                <a href="{{ route('admin.peer.rewards.index') }}" class="admin-btn admin-btn--outline">Rewards &amp; certificates</a>
                <a href="{{ route('admin.peer.audit.index') }}" class="admin-btn admin-btn--outline">Audit log</a>
                <a href="{{ route('admin.peer.settings.index') }}" class="admin-btn admin-btn--outline">Peer Learning settings</a>
            </div>
        </div>
    </section>
</div>
@endsection
