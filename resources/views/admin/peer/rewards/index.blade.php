@extends('layouts.admin')

@section('title', 'Peer Learning Rewards')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Recognition</div>
            <h1 class="admin-title">Points, badges and certificates</h1>
            <p class="admin-subtitle">Configure verified reward actions, maintain the badge catalog and issue or revoke printable certificates. Every change is written to the audit log.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.students.index') }}" class="admin-btn admin-btn--outline">Manage students</a>
            <a href="{{ route('admin.peer.audit.index') }}" class="admin-btn admin-btn--outline">Audit log</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-note" style="margin-bottom:20px;">
        <strong>Reward integrity:</strong> points are only awarded for verified actions (confirmed sessions, feedback, accepted answers and helpful marks). Each action is recorded once, and daily caps limit repeat awards. Points are never purchased or granted for messaging volume.
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Point rules</h2>
            <span class="admin-muted">{{ $rules->count() }} rule(s)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Rule</th>
                        <th>Points</th>
                        <th>Daily cap</th>
                        <th>Active</th>
                        <th>Save</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rules as $rule)
                        <tr>
                            <td>
                                <strong>{{ $rule->label }}</strong><br>
                                <span class="admin-muted">{{ $rule->key }}</span>
                            </td>
                            <td colspan="4">
                                <form method="POST" action="{{ route('admin.peer.rewards.rules.update', $rule) }}" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <div class="admin-field" style="min-width:190px;">
                                        <label for="rule_label_{{ $rule->id }}">Label</label>
                                        <input type="text" id="rule_label_{{ $rule->id }}" name="label" value="{{ $rule->label }}" maxlength="120" required>
                                    </div>
                                    <div class="admin-field" style="max-width:100px;">
                                        <label for="rule_points_{{ $rule->id }}">Points</label>
                                        <input type="number" id="rule_points_{{ $rule->id }}" name="points" value="{{ $rule->points }}" min="-1000" max="1000" required>
                                    </div>
                                    <div class="admin-field" style="max-width:110px;">
                                        <label for="rule_cap_{{ $rule->id }}">Daily cap</label>
                                        <input type="number" id="rule_cap_{{ $rule->id }}" name="daily_cap" value="{{ $rule->daily_cap }}" min="1" max="100" placeholder="None">
                                    </div>
                                    <label class="admin-check">
                                        <input type="checkbox" name="is_active" value="1" @checked($rule->is_active)>
                                        Active
                                    </label>
                                    <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-empty">No point rules. Run the reference seeder to install the defaults.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Badges</h2>
            <span class="admin-muted">{{ $badges->count() }} badge(s)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Badge</th>
                        <th>Criteria</th>
                        <th>Awards</th>
                        <th>Sort</th>
                        <th>Active</th>
                        <th>Save</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($badges as $badge)
                        <tr>
                            <td>
                                <strong>{{ $badge->name }}</strong><br>
                                <span class="admin-muted">{{ $badge->key }}</span>
                            </td>
                            <td colspan="5">
                                <form method="POST" action="{{ route('admin.peer.rewards.badges.update', $badge) }}" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <div class="admin-field" style="min-width:170px;">
                                        <label for="badge_name_{{ $badge->id }}">Name</label>
                                        <input type="text" id="badge_name_{{ $badge->id }}" name="name" value="{{ $badge->name }}" maxlength="120" required>
                                    </div>
                                    <div class="admin-field" style="min-width:190px;">
                                        <label for="badge_criteria_{{ $badge->id }}">Criteria</label>
                                        <select id="badge_criteria_{{ $badge->id }}" name="criteria_type" required>
                                            @foreach(\App\Enums\Peer\BadgeCriteria::cases() as $criteria)
                                                <option value="{{ $criteria->value }}" @selected($badge->criteria_type === $criteria)>{{ $criteria->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="admin-field" style="max-width:120px;">
                                        <label for="badge_value_{{ $badge->id }}">Threshold</label>
                                        <input type="number" id="badge_value_{{ $badge->id }}" name="criteria_value" value="{{ $badge->criteria_value }}" min="1" max="100000" required>
                                    </div>
                                    <div class="admin-field" style="max-width:90px;">
                                        <label for="badge_sort_{{ $badge->id }}">Sort</label>
                                        <input type="number" id="badge_sort_{{ $badge->id }}" name="sort_order" value="{{ $badge->sort_order }}" min="0" max="999">
                                    </div>
                                    <input type="hidden" name="description" value="{{ $badge->description }}">
                                    <input type="hidden" name="icon" value="{{ $badge->icon }}">
                                    <label class="admin-check">
                                        <input type="checkbox" name="is_active" value="1" @checked($badge->is_active)>
                                        Active
                                    </label>
                                    <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-empty">No badges defined.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-mini-title">Create a badge</div>
            <form method="POST" action="{{ route('admin.peer.rewards.badges.store') }}" class="admin-inline-form">
                @csrf
                <div class="admin-field" style="max-width:160px;">
                    <label for="new_badge_key">Key</label>
                    <input type="text" id="new_badge_key" name="key" value="{{ old('key') }}" maxlength="80" required placeholder="e.g. thirty_sessions">
                </div>
                <div class="admin-field" style="min-width:170px;">
                    <label for="new_badge_name">Name</label>
                    <input type="text" id="new_badge_name" name="name" value="{{ old('name') }}" maxlength="120" required>
                </div>
                <div class="admin-field" style="min-width:190px;">
                    <label for="new_badge_criteria">Criteria</label>
                    <select id="new_badge_criteria" name="criteria_type" required>
                        @foreach(\App\Enums\Peer\BadgeCriteria::cases() as $criteria)
                            <option value="{{ $criteria->value }}" @selected(old('criteria_type') === $criteria->value)>{{ $criteria->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field" style="max-width:120px;">
                    <label for="new_badge_value">Threshold</label>
                    <input type="number" id="new_badge_value" name="criteria_value" value="{{ old('criteria_value', 1) }}" min="1" max="100000" required>
                </div>
                <div class="admin-field" style="max-width:90px;">
                    <label for="new_badge_sort">Sort</label>
                    <input type="number" id="new_badge_sort" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999">
                </div>
                <div class="admin-field" style="min-width:200px;">
                    <label for="new_badge_description">Description</label>
                    <input type="text" id="new_badge_description" name="description" value="{{ old('description') }}" maxlength="1000" placeholder="Shown on the student achievements page">
                </div>
                <label class="admin-check">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Active
                </label>
                <button type="submit" class="admin-btn admin-btn--primary admin-btn--small">Create badge</button>
            </form>
        </div>
    </section>

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Issue a certificate</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.peer.rewards.certificates.issue') }}">
                    @csrf
                    <div class="admin-field">
                        <label for="certificate_user">Student</label>
                        <select id="certificate_user" name="user_id" required>
                            <option value="">Select a student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->user_id }}" @selected((string) old('user_id') === (string) $student->user_id)>
                                    {{ $student->display_name }} (&#64;{{ $student->handle }}){{ $student->school ? ' · '.$student->school->name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-field" style="margin-top:10px;">
                        <label for="certificate_type">Certificate type</label>
                        <select id="certificate_type" name="type" required>
                            @foreach(\App\Enums\Peer\CertificateType::cases() as $type)
                                <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-field" style="margin-top:10px;">
                        <label for="certificate_title">Title <span class="admin-muted">(optional)</span></label>
                        <input type="text" id="certificate_title" name="title" value="{{ old('title') }}" maxlength="160" placeholder="Defaults to the certificate type">
                    </div>
                    <div class="admin-form-row" style="margin-top:10px;">
                        <div class="admin-field">
                            <label for="certificate_start">Period start</label>
                            <input type="date" id="certificate_start" name="period_start" value="{{ old('period_start') }}">
                        </div>
                        <div class="admin-field">
                            <label for="certificate_end">Period end</label>
                            <input type="date" id="certificate_end" name="period_end" value="{{ old('period_end') }}">
                        </div>
                        <div class="admin-field" style="max-width:130px;">
                            <label for="certificate_sessions">Sessions</label>
                            <input type="number" id="certificate_sessions" name="sessions_count" value="{{ old('sessions_count') }}" min="0" max="10000" placeholder="Profile total">
                        </div>
                    </div>
                    <div class="admin-actions-row">
                        <button type="submit" class="admin-btn admin-btn--primary">Issue certificate</button>
                    </div>
                </form>

                <div class="admin-mini-title" style="margin-top:18px;">Mentors who meet the practical threshold</div>
                @forelse($eligibleMentors as $mentor)
                    <div class="admin-muted" style="margin-top:5px;">
                        {{ $mentor->display_name }} &middot; {{ $mentor->sessions_completed }} sessions
                        @if($mentor->rating_count > 0)
                            &middot; {{ number_format((float) $mentor->rating_avg, 1) }}/5
                        @endif
                        &middot; <a href="{{ route('admin.peer.students.show', $mentor) }}" class="admin-row-link">Review</a>
                    </div>
                @empty
                    <span class="admin-muted">No mentor has reached ten confirmed sessions yet.</span>
                @endforelse
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Recent certificates</h2>
                <span class="admin-muted">{{ $certificates->count() }} shown</span>
            </div>
            <div class="admin-card-body">
                @forelse($certificates as $certificate)
                    <div style="padding:10px 0;border-bottom:1px solid var(--line);">
                        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:6px;">
                            <strong>{{ $certificate->title }}</strong>
                            <span class="admin-badge admin-badge--{{ $certificate->status->tone() === 'success' ? 'success' : 'danger' }}">{{ $certificate->status->label() }}</span>
                        </div>
                        <div class="admin-muted">
                            {{ $certificate->user?->peerProfile?->display_name ?? $certificate->user?->name }}
                            &middot; {{ $certificate->certificate_number }}
                            &middot; {{ $certificate->issued_at?->format('M j, Y') }}
                        </div>
                        @if($certificate->isIssued())
                            <form method="POST" action="{{ route('admin.peer.rewards.certificates.revoke', $certificate) }}" class="admin-inline-form" style="margin-top:6px;">
                                @csrf
                                @method('PATCH')
                                <div class="admin-field" style="min-width:180px;">
                                    <label for="revoke_reason_{{ $certificate->id }}">Revoke reason</label>
                                    <input type="text" id="revoke_reason_{{ $certificate->id }}" name="reason" maxlength="1000" required>
                                </div>
                                <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Revoke</button>
                            </form>
                        @else
                            <div class="admin-muted">Revoked {{ $certificate->revoked_at?->format('M j, Y') }}: {{ $certificate->revoked_reason }}</div>
                        @endif
                    </div>
                @empty
                    <div class="admin-empty">No certificates issued yet.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
