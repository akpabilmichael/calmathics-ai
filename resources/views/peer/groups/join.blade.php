<x-peer-layout
    title="Join Study Group"
    description="You have been invited to a CalMathics Peer Learning study group."
    active="groups"
>
    <x-slot name="actions">
        <a href="{{ route('peer.groups.index') }}" class="peer-btn peer-btn--outline peer-btn--small">All groups</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <section class="peer-card">
            <div class="peer-card-body">
                <div class="peer-profile-head">
                    <span class="peer-avatar-large" aria-hidden="true">{{ strtoupper(substr($group->name, 0, 1)) }}</span>
                    <div>
                        <h2 style="font-size:21px;">{{ $group->name }}</h2>
                        <div class="peer-profile-handle">{{ $group->subject?->name }} · {{ $group->visibility->label() }}</div>
                    </div>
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
                    <span class="peer-pill">{{ $group->subject?->name }}</span>
                    <span class="peer-pill">{{ $group->meeting_schedule ?? 'Schedule not set' }}</span>
                    <span class="peer-pill">Owner: {{ $group->owner?->peerProfile?->display_name ?? 'Student' }}</span>
                </div>

                <form method="POST" action="{{ route('peer.groups.invites.accept', $invite->token) }}" style="margin-top:16px;">
                    @csrf
                    <button type="submit" class="peer-btn peer-btn--gold">Join this study group</button>
                </form>
            </div>
        </section>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Before you join</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <div class="peer-list-item"><div><div class="peer-list-title">Be respectful</div><div class="peer-list-meta">Groups are for academic support, not personal chat or advertising.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Keep it safe</div><div class="peer-list-meta">Never share phone numbers, emails, social handles or addresses.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Report concerns</div><div class="peer-list-meta">Every post and comment can be reported to CalMathics.</div></div></div>
                    </div>
                    <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:12px;">Read the rules</a>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
