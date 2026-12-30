<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentorApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MentorApplicationSubmitted extends Notification
{
    use Queueable;

    public function __construct(public MentorApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'mentor_application_submitted',
            'title' => 'New mentor application',
            'message' => ($this->application->user?->name ?? 'A student').' applied to become a Peer Learning mentor.',
            'url' => route('admin.peer.applications.show', $this->application),
        ];
    }
}
