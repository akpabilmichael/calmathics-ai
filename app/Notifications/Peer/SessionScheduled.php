<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentoringSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SessionScheduled extends Notification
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
            'type' => 'session_scheduled',
            'title' => 'Mentoring session scheduled',
            'message' => $this->session->title.' is scheduled for '.$this->session->scheduled_start_at?->format('M j, Y g:i A').'.',
            'url' => route('peer.sessions.show', $this->session),
        ];
    }
}
