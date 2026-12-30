@php
    $user = auth()->user();
    $isOwner = $group->owner_id === $user->id;
    $inviteToken = session('group_invite_token') ?: $invite?->token;
@endphp

<x-peer-layout
    title="{{ $group->name }}"
    description="{{ $group->subject?->name }} study group. Keep discussions focused, respectful and safe."
    active="groups"
>
    <x-slot name="actions">
        <a href="{{ route('peer.groups.index') }}" class="peer-btn peer-btn--outline peer-btn--small">All groups</a>
        @if($canModerate)
            <form method="POST" action="{{ route('peer.groups.invites.store', $group) }}">
                @csrf
                <button type="submit" class="peer-btn peer-btn--gold peer-btn--small">Generate invite link</button>
            </form>
        @endif
    </x-slot>

    @if($inviteToken)
        <div class="peer-alert peer-alert--info">
            <strong>Invite link:</strong>
            <a href="{{ route('peer.groups.invites.show', $inviteToken) }}" style="text-decoration:underline;overflow-wrap:anywhere;">
                {{ route('peer.groups.invites.show', $inviteToken) }}
            </a>
            <div style="margin-top:5px;">Share this link with students from other schools. It expires after 14 days or 10 uses.</div>
        </div>
    @endif

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-body">
                    <div class="peer-profile-head">
                        <span class="peer-avatar-large" aria-hidden="true">{{ strtoupper(substr($group->name, 0, 1)) }}</span>
                        <div style="min-width:0;">
                            <h2 style="font-size:21px;">{{ $group->name }}</h2>
                            <div class="peer-profile-handle">{{ $group->subject?->name }} · {{ $group->visibility->label() }}</div>
                        </div>
                        <span class="peer-pill peer-pill--{{ $group->status->tone() }}" style="margin-left:auto;">{{ $group->status->label() }}</span>
                    </div>

                    <p class="peer-muted" style="margin-top:12px;white-space:pre-line;color:#33415C;">{{ $group->description }}</p>

                    @if($group->objectives)
                        <div class="peer-divider"></div>
                        <div class="peer-field">
                            <label>Learning objectives</label>
                            <p class="peer-muted" style="white-space:pre-line;color:#33415C;">{{ $group->objectives }}</p>
                        </div>
                    @endif

                    <div class="peer-tag-row" style="margin-top:12px;">
                        <span class="peer-pill">{{ $group->activeMembers->count() }} / {{ $group->max_members }} members</span>
                        @if($group->meeting_schedule)
                            <span class="peer-pill">{{ $group->meeting_schedule }}</span>
                        @endif
                        <span class="peer-pill">{{ $group->school?->name ?? 'Cross-school' }}</span>
                        <span class="peer-pill">{{ $group->region?->name ?? 'Ghana' }}</span>
                    </div>

                    <div class="peer-form-actions">
                        @if($membership && $membership->status === \App\Enums\Peer\GroupMemberStatus::Active)
                            @if(! $isOwner)
                                <form method="POST" action="{{ route('peer.groups.leave', $group) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">Leave group</button>
                                </form>
                            @endif
                        @elseif($canJoin)
                            <form method="POST" action="{{ route('peer.groups.join', $group) }}">
                                @csrf
                                <button type="submit" class="peer-btn peer-btn--gold peer-btn--small">Join group</button>
                            </form>
                        @elseif($group->visibility === \App\Enums\Peer\GroupVisibility::InviteOnly)
                            <span class="peer-pill">Invite only — use an invitation link to join</span>
                        @endif
                    </div>
                </div>
            </section>

            @if($canPost)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Add a post</h2>
                            <p class="peer-card-sub">Share a question, explanation or study update with the group.</p>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <form method="POST" action="{{ route('peer.groups.posts.store', $group) }}">
                            @csrf
                            <div class="peer-field">
                                <label for="body">Post</label>
                                <textarea id="body" name="body" maxlength="3000" required placeholder="What would you like to discuss?">{{ old('body') }}</textarea>
                                <span class="peer-help">No phone numbers, emails, social handles or external links.</span>
                                @error('body') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="peer-form-grid">
                                <div class="peer-field">
                                    <label for="type">Post type</label>
                                    <select id="type" name="type">
                                        <option value="discussion">Discussion</option>
                                        <option value="resource">Resource</option>
                                        @if($canModerate)
                                            <option value="announcement">Announcement</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="peer-form-actions">
                                <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Post to group</button>
                            </div>
                        </form>
                    </div>
                </section>
            @endif

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Group discussion</h2>
                        <p class="peer-card-sub">{{ $group->posts->count() }} post(s)</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    @if($group->posts->isEmpty())
                        <div class="peer-empty">
                            <strong>No posts yet</strong>
                            Start the discussion with a question or a useful explanation.
                        </div>
                    @else
                        <div class="peer-stack">
                            @foreach($group->posts as $post)
                                <article class="peer-card" style="box-shadow:none;">
                                    <div class="peer-card-body">
                                        <div class="peer-message-meta">
                                            <span>{{ $post->author?->peerProfile?->display_name ?? 'Student' }} · {{ $post->type?->label() }}</span>
                                            <span>{{ $post->created_at?->format('M j, g:i A') }}</span>
                                        </div>
                                        @if($post->is_pinned)
                                            <span class="peer-pill peer-pill--gold" style="margin-bottom:6px;">Pinned</span>
                                        @endif
                                        @if(! $post->isVisible())
                                            <div class="peer-alert peer-alert--danger" style="margin-bottom:8px;">This post is hidden from students.</div>
                                        @endif
                                        <div class="peer-message-body">{{ $post->body }}</div>

                                        <div class="peer-form-actions">
                                            @if($post->author_id !== $user->id)
                                                <details>
                                                    <summary style="cursor:pointer;color:var(--muted);font-size:10.5px;font-weight:700;">Report post</summary>
                                                    <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:8px;">
                                                        @csrf
                                                        <input type="hidden" name="reportable_type" value="group_post">
                                                        <input type="hidden" name="reportable_id" value="{{ $post->id }}">
                                                        <div class="peer-field">
                                                            <label for="post_category_{{ $post->id }}">Reason</label>
                                                            <select id="post_category_{{ $post->id }}" name="category" required>
                                                                @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                                                    <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="peer-field">
                                                            <label for="post_details_{{ $post->id }}">Details <span class="peer-label-note">(optional)</span></label>
                                                            <textarea id="post_details_{{ $post->id }}" name="details" maxlength="2000" style="min-height:70px;"></textarea>
                                                        </div>
                                                        <button type="submit" class="peer-btn peer-btn--danger peer-btn--small">Send report</button>
                                                    </form>
                                                </details>
                                            @endif

                                            @if($canModerate)
                                                <form method="POST" action="{{ route('peer.groups.posts.moderate', [$group, $post]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="action" value="pin">
                                                    <button type="submit" class="peer-btn peer-btn--quiet peer-btn--small">{{ $post->is_pinned ? 'Unpin' : 'Pin' }}</button>
                                                </form>
                                                <form method="POST" action="{{ route('peer.groups.posts.moderate', [$group, $post]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="action" value="{{ $post->isVisible() ? 'hide' : 'show' }}">
                                                    <button type="submit" class="peer-btn peer-btn--danger peer-btn--small">{{ $post->isVisible() ? 'Hide' : 'Show' }}</button>
                                                </form>
                                            @endif
                                        </div>

                                        @if($post->isVisible())
                                            <div class="peer-divider"></div>
                                            <div class="peer-stack" style="gap:8px;">
                                                @foreach($post->comments as $comment)
                                                    <div class="peer-message">
                                                        <div class="peer-message-meta">
                                                            <span>{{ $comment->user?->peerProfile?->display_name ?? 'Student' }}</span>
                                                            <span>{{ $comment->created_at?->format('M j, g:i A') }}</span>
                                                        </div>
                                                        <div class="peer-message-body">{{ $comment->body }}</div>
                                                        @if($comment->user_id !== $user->id)
                                                            <details style="margin-top:5px;">
                                                                <summary style="cursor:pointer;color:var(--muted);font-size:10px;font-weight:700;">Report comment</summary>
                                                                <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:8px;">
                                                                    @csrf
                                                                    <input type="hidden" name="reportable_type" value="comment">
                                                                    <input type="hidden" name="reportable_id" value="{{ $comment->id }}">
                                                                    <div class="peer-field">
                                                                        <label for="group_comment_category_{{ $comment->id }}">Reason</label>
                                                                        <select id="group_comment_category_{{ $comment->id }}" name="category" required>
                                                                            @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                                                                <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <button type="submit" class="peer-btn peer-btn--danger peer-btn--small">Send report</button>
                                                                </form>
                                                            </details>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>

                                            <form method="POST" action="{{ route('peer.comments.store') }}" style="margin-top:10px;">
                                                @csrf
                                                <input type="hidden" name="commentable_type" value="group_post">
                                                <input type="hidden" name="commentable_id" value="{{ $post->id }}">
                                                <div class="peer-field">
                                                    <label for="comment_{{ $post->id }}">Comment</label>
                                                    <input type="text" id="comment_{{ $post->id }}" name="body" maxlength="1000" required placeholder="Add a short comment">
                                                </div>
                                                <button type="submit" class="peer-btn peer-btn--outline peer-btn--small" style="margin-top:8px;">Comment</button>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Members</h2>
                    <span class="peer-muted">{{ $group->activeMembers->count() }}</span>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        @foreach($group->activeMembers as $member)
                            <div class="peer-list-item">
                                <div>
                                    <div class="peer-list-title">{{ $member->user?->peerProfile?->display_name ?? $member->user?->name }}</div>
                                    <div class="peer-list-meta">{{ $member->role?->label() }} · {{ $member->user?->peerProfile?->school?->name ?? 'School not linked' }}</div>
                                </div>
                                <span class="peer-pill">{{ $member->role?->label() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Safety</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Group posts and comments are reportable. Never share personal contact details or arrange private meetings through the group.</p>

                    @if($membership && $membership->status === \App\Enums\Peer\GroupMemberStatus::Active && $group->owner_id !== $user->id)
                        <details style="margin-top:12px;">
                            <summary style="cursor:pointer;color:var(--danger);font-size:12px;font-weight:700;">Report this group</summary>
                            <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:10px;">
                                @csrf
                                <input type="hidden" name="reportable_type" value="group">
                                <input type="hidden" name="reportable_id" value="{{ $group->id }}">
                                <div class="peer-field">
                                    <label for="group_report_category">Reason</label>
                                    <select id="group_report_category" name="category" required>
                                        @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                            <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="peer-field">
                                    <label for="group_report_details">Details <span class="peer-label-note">(optional)</span></label>
                                    <textarea id="group_report_details" name="details" maxlength="2000" style="min-height:70px;"></textarea>
                                </div>
                                <button type="submit" class="peer-btn peer-btn--danger peer-btn--small peer-btn--block">Send report</button>
                            </form>
                        </details>
                    @endif

                    <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block" style="margin-top:12px;">Safety &amp; conduct</a>
                </div>
            </section>

            @if($isOwner && $group->status === \App\Enums\Peer\GroupStatus::Active)
                <section class="peer-card">
                    <div class="peer-card-head">
                        <h2 class="peer-card-title">Group owner</h2>
                    </div>
                    <div class="peer-card-body">
                        <p class="peer-muted">Archiving closes the group to new posts while keeping the record for members and moderators.</p>
                        <form method="POST" action="{{ route('peer.groups.archive', $group) }}" style="margin-top:10px;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="peer-btn peer-btn--danger peer-btn--small peer-btn--block">Archive group</button>
                        </form>
                    </div>
                </section>
            @endif
        </aside>
    </div>
</x-peer-layout>
