<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentoringSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SessionCompleted extends Notification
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
            'type' => 'session_completed',
            'title' => 'Mentoring session completed',
            'message' => '"'.$this->session->title.'" was confirmed as completed. Thank you for supporting a peer.',
            'url' => route('peer.sessions.show', $this->session),
        ];
    }
}
