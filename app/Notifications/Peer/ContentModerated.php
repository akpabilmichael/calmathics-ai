<?php

namespace App\Notifications\Peer;

use App\Models\Peer\SessionMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ContentModerated extends Notification
{
    use Queueable;

    public function __construct(
        public SessionMessage $message,
        public ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'content_moderated',
            'title' => 'A message was reviewed',
            'message' => 'CalMathics hid one of your session messages during moderation.'
                .($this->reason ? ' Reason: '.$this->reason : ''),
            'url' => $this->message->session_id
                ? route('peer.sessions.show', $this->message->session_id)
                : route('peer.guidelines'),
        ];
    }
}
