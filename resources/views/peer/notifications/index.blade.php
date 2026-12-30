<x-peer-layout
    title="Notifications"
    description="Updates about mentoring requests, sessions, mentor applications and moderation."
    active=""
>
    <x-slot name="actions">
        <form method="POST" action="{{ route('peer.notifications.read-all') }}">
            @csrf
            <button type="submit" class="peer-btn peer-btn--outline peer-btn--small">Mark all as read</button>
        </form>
    </x-slot>

    <section class="peer-card">
        <div class="peer-card-head">
            <h2 class="peer-card-title">Your notifications</h2>
            <span class="peer-muted">{{ $notifications->total() }} total</span>
        </div>
        <div class="peer-card-body">
            @if($notifications->isEmpty())
                <div class="peer-empty">
                    <strong>No notifications yet</strong>
                    Updates about mentoring and applications will appear here.
                </div>
            @else
                <div class="peer-list">
                    @foreach($notifications as $notification)
                        <a href="{{ route('peer.notifications.read', $notification->id) }}" class="peer-list-item" style="text-decoration:none;">
                            <div>
                                <div class="peer-list-title">
                                    {{ $notification->data['title'] ?? 'Peer Learning update' }}
                                    @if($notification->read_at === null)
                                        <span class="peer-pill peer-pill--gold" style="margin-left:6px;">New</span>
                                    @endif
                                </div>
                                <div class="peer-list-meta">{{ $notification->data['message'] ?? '' }}</div>
                                <div class="peer-list-meta">{{ $notification->created_at?->diffForHumans() }}</div>
                            </div>
                            <span class="peer-pill {{ $notification->read_at ? 'peer-pill--success' : 'peer-pill--info' }}">{{ $notification->read_at ? 'Read' : 'Unread' }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="peer-pagination">{{ $notifications->links('peer.partials.pagination') }}</div>
</x-peer-layout>
