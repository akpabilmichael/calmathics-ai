<?php

namespace App\Notifications\Peer;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AccountRestricted extends Notification
{
    use Queueable;

    public function __construct(
        public string $status,
        public ?string $reason = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'account_status_changed',
            'title' => 'Peer Learning account update',
            'message' => 'Your Peer Learning participation status is now: '.$this->status.'.'
                .($this->reason ? ' Reason: '.$this->reason : ''),
            'url' => route('peer.guidelines'),
        ];
    }
}
