@php($user = auth()->user())

<x-peer-layout
    title="Achievements"
    description="Your points, badges, certificates, learning goals and progress across Peer Learning."
    active="achievements"
>
    <x-slot name="actions">
        <a href="{{ route('peer.profile') }}" class="peer-btn peer-btn--outline peer-btn--small">My profile</a>
        <a href="{{ route('learning-resources') }}" class="peer-btn peer-btn--primary peer-btn--small">Learning resources</a>
    </x-slot>

    <div class="peer-stats">
        <div class="peer-stat peer-stat--gold">
            <div class="peer-stat-label">Points</div>
            <div class="peer-stat-value">{{ number_format($stats['points']) }}</div>
            <div class="peer-stat-note">Verified academic support</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Mentor sessions</div>
            <div class="peer-stat-value">{{ number_format($stats['mentor_sessions']) }}</div>
            <div class="peer-stat-note">Completed as a mentor</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Learning sessions</div>
            <div class="peer-stat-value">{{ number_format($stats['learning_sessions']) }}</div>
            <div class="peer-stat-note">All confirmed sessions</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Subjects studied</div>
            <div class="peer-stat-value">{{ number_format($stats['subjects_studied']) }}</div>
            <div class="peer-stat-note">Through mentoring</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Accepted answers</div>
            <div class="peer-stat-value">{{ number_format($stats['accepted_answers']) }}</div>
            <div class="peer-stat-note">Answers marked by askers</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Agreements</div>
            <div class="peer-stat-value">{{ number_format($stats['helpful_marks']) }}</div>
            <div class="peer-stat-note">Received on answers</div>
        </div>
        <div class="peer-stat">
            <div class="peer-stat-label">Recognition</div>
            <div class="peer-stat-value">{{ $badges->filter(fn ($badge) => $badge->awards->isNotEmpty())->count() }}</div>
            <div class="peer-stat-note">Badges earned</div>
        </div>
    </div>

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Learning goals</h2>
                        <p class="peer-card-sub">Set a target and track your progress. Goal progress updates automatically for sessions, answers and group posts.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <details>
                        <summary style="cursor:pointer;color:var(--blue-600);font-size:12.5px;font-weight:800;">Add a learning goal</summary>
                        <form method="POST" action="{{ route('peer.goals.store') }}" style="margin-top:12px;">
                            @csrf
                            <div class="peer-form-grid">
                                <div class="peer-field peer-span-2">
                                    <label for="goal_title">Goal</label>
                                    <input type="text" id="goal_title" name="title" value="{{ old('title') }}" maxlength="160" required placeholder="e.g. Complete five Physics sessions">
                                </div>
                                <div class="peer-field">
                                    <label for="goal_subject">Subject <span class="peer-label-note">(optional)</span></label>
                                    <select id="goal_subject" name="subject_id">
                                        <option value="">Any subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="peer-field">
                                    <label for="goal_target_type">Track</label>
                                    <select id="goal_target_type" name="target_type" required>
                                        @foreach(\App\Enums\Peer\GoalTargetType::cases() as $targetType)
                                            @continue($targetType === \App\Enums\Peer\GoalTargetType::GroupPosts)
                                            <option value="{{ $targetType->value }}" @selected(old('target_type') === $targetType->value)>{{ $targetType->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="peer-field">
                                    <label for="goal_target_value">Target</label>
                                    <input type="number" id="goal_target_value" name="target_value" value="{{ old('target_value', 1) }}" min="1" max="1000" required>
                                </div>
                                <div class="peer-field">
                                    <label for="goal_due_date">Due date <span class="peer-label-note">(optional)</span></label>
                                    <input type="date" id="goal_due_date" name="due_date" value="{{ old('due_date') }}">
                                </div>
                                <div class="peer-field peer-span-2">
                                    <label for="goal_description">Notes <span class="peer-label-note">(optional)</span></label>
                                    <textarea id="goal_description" name="description" maxlength="1000" style="min-height:70px;">{{ old('description') }}</textarea>
                                </div>
                            </div>
                            <div class="peer-form-actions">
                                <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Add goal</button>
                            </div>
                        </form>
                    </details>

                    <div class="peer-divider"></div>

                    @if($goals->isEmpty())
                        <div class="peer-empty">
                            <strong>No learning goals yet</strong>
                            Add a small, specific goal. Progress is tracked automatically where possible.
                        </div>
                    @else
                        <div class="peer-stack">
                            @foreach($goals as $goal)
                                <article class="peer-card" style="box-shadow:none;">
                                    <div class="peer-card-body">
                                        <div style="display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:8px;">
                                            <div>
                                                <h3 style="font-size:14px;">{{ $goal->title }}</h3>
                                                <div class="peer-muted">{{ $goal->target_type?->label() }}{{ $goal->subject ? ' · '.$goal->subject->name : '' }}</div>
                                            </div>
                                            <span class="peer-pill peer-pill--{{ $goal->status->tone() }}">{{ $goal->status->label() }}</span>
                                        </div>

                                        <div class="peer-progress" style="margin-top:10px;" role="progressbar" aria-valuenow="{{ $goal->progressPercent() }}" aria-valuemin="0" aria-valuemax="100">
                                            <span style="width: {{ $goal->progressPercent() }}%;"></span>
                                        </div>
                                        <div class="peer-muted" style="margin-top:5px;">{{ $goal->current_value }} / {{ $goal->target_value }} ({{ $goal->progressPercent() }}%){{ $goal->due_date ? ' · due '.$goal->due_date->format('M j, Y') : '' }}</div>

                                        <div class="peer-form-actions">
                                            <details>
                                                <summary style="cursor:pointer;color:var(--blue-600);font-size:11px;font-weight:700;">Edit goal</summary>
                                                <form method="POST" action="{{ route('peer.goals.update', $goal) }}" style="margin-top:8px;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="peer-form-grid">
                                                        <div class="peer-field peer-span-2">
                                                            <label for="edit_title_{{ $goal->id }}">Goal</label>
                                                            <input type="text" id="edit_title_{{ $goal->id }}" name="title" value="{{ $goal->title }}" maxlength="160" required>
                                                        </div>
                                                        <div class="peer-field">
                                                            <label for="edit_type_{{ $goal->id }}">Track</label>
                                                            <select id="edit_type_{{ $goal->id }}" name="target_type">
                                                                @foreach(\App\Enums\Peer\GoalTargetType::cases() as $targetType)
                                                                    <option value="{{ $targetType->value }}" @selected($goal->target_type === $targetType)>{{ $targetType->label() }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="peer-field">
                                                            <label for="edit_value_{{ $goal->id }}">Target</label>
                                                            <input type="number" id="edit_value_{{ $goal->id }}" name="target_value" value="{{ $goal->target_value }}" min="1" max="1000" required>
                                                        </div>
                                                        <div class="peer-field">
                                                            <label for="edit_subject_{{ $goal->id }}">Subject</label>
                                                            <select id="edit_subject_{{ $goal->id }}" name="subject_id">
                                                                <option value="">Any subject</option>
                                                                @foreach($subjects as $subject)
                                                                    <option value="{{ $subject->id }}" @selected($goal->curriculum_subject_id === $subject->id)>{{ $subject->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="peer-field">
                                                            <label for="edit_due_{{ $goal->id }}">Due date</label>
                                                            <input type="date" id="edit_due_{{ $goal->id }}" name="due_date" value="{{ $goal->due_date?->toDateString() }}">
                                                        </div>
                                                        @if($goal->target_type === \App\Enums\Peer\GoalTargetType::Custom)
                                                            <div class="peer-field peer-span-2">
                                                                <label for="edit_current_{{ $goal->id }}">Current progress</label>
                                                                <input type="number" id="edit_current_{{ $goal->id }}" name="current_value" value="{{ $goal->current_value }}" min="0" max="1000">
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <button type="submit" class="peer-btn peer-btn--outline peer-btn--small" style="margin-top:8px;">Save goal</button>
                                                </form>
                                            </details>

                                            <form method="POST" action="{{ route('peer.goals.destroy', $goal) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">Archive</button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Badges</h2>
                        <p class="peer-card-sub">Recognition for meaningful academic support.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-badge-grid">
                        @foreach($badges as $badge)
                            @php($earned = $badge->awards->isNotEmpty())
                            <div class="peer-badge {{ $earned ? 'peer-badge--earned' : '' }}">
                                <div class="peer-badge-icon">{{ strtoupper(substr($badge->name, 0, 1)) }}</div>
                                <div class="peer-badge-name">{{ $badge->name }}</div>
                                <div class="peer-badge-note">{{ $badge->description ?: $badge->criteria_type?->label().': '.$badge->criteria_value }}</div>
                                <div class="peer-pill {{ $earned ? 'peer-pill--success' : '' }}" style="margin-top:6px;">{{ $earned ? 'Earned' : 'Locked' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Certificates</h2>
                        <p class="peer-card-sub">Verifiable recognition issued by CalMathics.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    @if($certificates->isEmpty())
                        <div class="peer-empty">
                            <strong>No certificates yet</strong>
                            Certificates are issued for qualifying mentor contributions and participation.
                        </div>
                    @else
                        <div class="peer-list">
                            @foreach($certificates as $certificate)
                                <div class="peer-list-item">
                                    <div>
                                        <div class="peer-list-title">{{ $certificate->title }}</div>
                                        <div class="peer-list-meta">{{ $certificate->type?->label() }} · {{ $certificate->certificate_number }} · {{ $certificate->issued_at?->format('M j, Y') }}</div>
                                    </div>
                                    <div style="display:flex;gap:6px;align-items:center;">
                                        <span class="peer-pill peer-pill--{{ $certificate->status->tone() }}">{{ $certificate->status->label() }}</span>
                                        <a href="{{ route('peer.certificates.show', $certificate) }}" class="peer-btn peer-btn--outline peer-btn--small">View</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <div class="peer-grid peer-grid--3">
                <section class="peer-card">
                    <div class="peer-card-head"><h2 class="peer-card-title">Points leaders</h2></div>
                    <div class="peer-card-body">
                        @forelse($pointsLeaderboard as $leader)
                            <div class="peer-leaderboard-row">
                                <span><span class="peer-leaderboard-rank">#{{ $loop->iteration }}</span>{{ $leader->display_name }}</span>
                                <strong>{{ number_format($leader->points_balance) }}</strong>
                            </div>
                        @empty
                            <p class="peer-muted">No points awarded yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="peer-card">
                    <div class="peer-card-head"><h2 class="peer-card-title">Mentor leaders</h2></div>
                    <div class="peer-card-body">
                        @forelse($mentorLeaderboard as $leader)
                            <div class="peer-leaderboard-row">
                                <span><span class="peer-leaderboard-rank">#{{ $loop->iteration }}</span>{{ $leader->display_name }}</span>
                                <strong>{{ $leader->sessions_completed }} sessions</strong>
                            </div>
                        @empty
                            <p class="peer-muted">No mentor sessions yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="peer-card">
                    <div class="peer-card-head"><h2 class="peer-card-title">Answer helpers</h2></div>
                    <div class="peer-card-body">
                        @forelse($helperLeaderboard as $leader)
                            <div class="peer-leaderboard-row">
                                <span><span class="peer-leaderboard-rank">#{{ $loop->iteration }}</span>{{ $leader->display_name }}</span>
                                <strong>{{ $leader->accepted_answers_count }}</strong>
                            </div>
                        @empty
                            <p class="peer-muted">No accepted answers yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-body">
                    <div class="peer-profile-head">
                        <span class="peer-avatar-large" aria-hidden="true">{{ $profile->initials }}</span>
                        <div>
                            <h2>{{ $profile->display_name }}</h2>
                            <div class="peer-profile-handle">&#64;{{ $profile->handle }}</div>
                            <div class="peer-pill peer-pill--gold" style="margin-top:6px;">{{ number_format($profile->points_balance) }} points</div>
                        </div>
                    </div>
                    <div class="peer-form-actions">
                        <a href="{{ route('peer.profile') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block">View profile</a>
                        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--primary peer-btn--small peer-btn--block">My mentoring</a>
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head"><h2 class="peer-card-title">Recent activity</h2></div>
                <div class="peer-card-body">
                    @if($recentActivity->isEmpty())
                        <p class="peer-muted">No activity recorded yet. Start with a question, a group or a mentoring session.</p>
                    @else
                        <div class="peer-list">
                            @foreach($recentActivity as $event)
                                <div class="peer-list-item">
                                    <div>
                                        <div class="peer-list-title">{{ $event->type?->label() ?? 'Activity' }}</div>
                                        <div class="peer-list-meta">{{ $event->occurred_at?->format('M j, Y') }}{{ $event->subject ? ' · '.$event->subject->name : '' }}</div>
                                    </div>
                                    @if($event->points)
                                        <span class="peer-pill peer-pill--gold">+{{ $event->points }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head"><h2 class="peer-card-title">How recognition works</h2></div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <div class="peer-list-item"><div><div class="peer-list-title">Points</div><div class="peer-list-meta">Earned from confirmed sessions, feedback, accepted answers and agreements.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Badges</div><div class="peer-list-meta">Milestones for mentoring, answering, group contribution and ratings.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Certificates</div><div class="peer-list-meta">Issued by CalMathics for qualifying contributions and verifiable online.</div></div></div>
                    </div>
                    <div class="peer-note" style="margin-top:10px;">Rewards reflect verified academic support, not purchases or the number of messages sent.</div>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
