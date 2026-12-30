<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentoringSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SessionCancelled extends Notification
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
            'type' => 'session_cancelled',
            'title' => 'Mentoring session cancelled',
            'message' => '"'.$this->session->title.'" was cancelled.'.($this->session->cancellation_reason ? ' Reason: '.$this->session->cancellation_reason : ''),
            'url' => route('peer.sessions.show', $this->session),
        ];
    }
}
