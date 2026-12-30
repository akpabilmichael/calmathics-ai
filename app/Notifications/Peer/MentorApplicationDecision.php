<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentorApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MentorApplicationDecision extends Notification
{
    use Queueable;

    public function __construct(
        public MentorApplication $application,
        public bool $approved
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'mentor_application_decision',
            'title' => $this->approved ? 'You are now a peer mentor' : 'Mentor application update',
            'message' => $this->approved
                ? 'CalMathics approved your mentor application. You can now receive mentoring requests.'
                : 'Your mentor application was not approved. Review the decision notes and apply again when ready.',
            'url' => route('peer.mentor.application'),
        ];
    }
}
