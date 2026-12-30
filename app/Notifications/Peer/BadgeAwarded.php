<?php

namespace App\Notifications\Peer;

use App\Models\Peer\Badge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BadgeAwarded extends Notification
{
    use Queueable;

    public function __construct(public Badge $badge)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'badge_awarded',
            'title' => 'New badge earned',
            'message' => 'You earned the "'.$this->badge->name.'" badge.',
            'url' => route('peer.achievements.index'),
        ];
    }
}
