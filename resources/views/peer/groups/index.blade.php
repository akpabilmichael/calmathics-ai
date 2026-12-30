<x-peer-layout
    title="Study Groups"
    description="Join subject-based study groups, learn with students from other schools and work through difficult topics together."
    active="groups"
>
    <x-slot name="actions">
        <a href="{{ route('peer.groups.create') }}" class="peer-btn peer-btn--gold peer-btn--small">Create a study group</a>
    </x-slot>

    <div class="peer-note" style="margin-bottom:16px;">
        <strong>Groups are moderated learning spaces.</strong> Keep discussions focused on the subject. Do not share phone numbers, emails, social handles or external links. Report anything unsafe.
    </div>

    <section class="peer-card">
        <div class="peer-card-head">
            <h2 class="peer-card-title">Find a group</h2>
            <span class="peer-muted">{{ $groups->total() }} group(s)</span>
        </div>
        <div class="peer-card-body">
            <form method="GET" action="{{ route('peer.groups.index') }}" class="peer-form-grid peer-form-grid--3">
                <div class="peer-field">
                    <label for="subject_id">Subject</label>
                    <select id="subject_id" name="subject_id">
                        <option value="">All subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((string) ($filters['subject_id'] ?? '') === (string) $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="peer-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Group name or description">
                </div>
                <div class="peer-field" style="align-content:end;">
                    <label class="peer-check" for="mine">
                        <input type="checkbox" id="mine" name="mine" value="1" @checked($filters['mine'] ?? false)>
                        <span>Only groups I have joined</span>
                    </label>
                </div>
                <div class="peer-form-actions peer-span-2" style="grid-column:1/-1;">
                    <button type="submit" class="peer-btn peer-btn--primary">Search groups</button>
                    <a href="{{ route('peer.groups.index') }}" class="peer-btn peer-btn--quiet">Reset</a>
                </div>
            </form>
        </div>
    </section>

    @if($groups->isEmpty())
        <section class="peer-card">
            <div class="peer-card-body">
                <div class="peer-empty">
                    <strong>No study groups match those filters</strong>
                    Try another subject or create a group for a topic you want to study.
                    <div style="margin-top:12px;">
                        <a href="{{ route('peer.groups.create') }}" class="peer-btn peer-btn--primary peer-btn--small">Create a group</a>
                    </div>
                </div>
            </div>
        </section>
    @else
        <div class="peer-grid peer-grid--2">
            @foreach($groups as $group)
                <article class="peer-card">
                    <div class="peer-card-body">
                        <div class="peer-profile-head">
                            <span class="peer-avatar-large" aria-hidden="true">{{ strtoupper(substr($group->name, 0, 1)) }}</span>
                            <div style="min-width:0;">
                                <h2 style="font-size:16px;">{{ $group->name }}</h2>
                                <div class="peer-profile-handle">{{ $group->subject?->name }} · {{ $group->visibility->label() }}</div>
                            </div>
                            @if($group->is_member)
                                <span class="peer-pill peer-pill--success" style="margin-left:auto;">Member</span>
                            @endif
                        </div>

                        <p class="peer-muted" style="margin-top:10px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">{{ $group->description }}</p>

                        <dl class="peer-kv" style="margin-top:12px;">
                            <div class="peer-kv-row">
                                <dt>Owner</dt>
                                <dd>{{ $group->owner?->peerProfile?->display_name ?? 'Student' }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Members</dt>
                                <dd>{{ $group->active_members_count }} / {{ $group->max_members }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>School</dt>
                                <dd>{{ $group->school?->name ?? 'Cross-school' }}</dd>
                            </div>
                        </dl>

                        <div class="peer-form-actions">
                            @if($group->is_member)
                                <a href="{{ route('peer.groups.show', $group) }}" class="peer-btn peer-btn--primary peer-btn--small">Open group</a>
                            @elseif($group->visibility === \App\Enums\Peer\GroupVisibility::InviteOnly)
                                <span class="peer-pill">Invite only</span>
                            @elseif($group->active_members_count >= $group->max_members)
                                <span class="peer-pill peer-pill--warning">Group full</span>
                            @else
                                <a href="{{ route('peer.groups.show', $group) }}" class="peer-btn peer-btn--primary peer-btn--small">View and join</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $groups->links('peer.partials.pagination') }}
    @endif
</x-peer-layout>
