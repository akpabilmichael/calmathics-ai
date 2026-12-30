<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentoringSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SessionAwaitingConfirmation extends Notification
{
    use Queueable;

    public function __construct(public MentoringSession $session) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'session_awaiting_confirmation',
            'title' => 'Confirm your mentoring session',
            'message' => 'Your mentor marked "'.$this->session->title.'" as complete. Please confirm.',
            'url' => route('peer.sessions.show', $this->session),
        ];
    }
}
