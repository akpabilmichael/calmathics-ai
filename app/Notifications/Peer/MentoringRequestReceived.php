<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentoringRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MentoringRequestReceived extends Notification
{
    use Queueable;

    public function __construct(public MentoringRequest $mentoringRequest) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $mentee = $this->mentoringRequest->mentee?->peerProfile;

        return [
            'type' => 'mentoring_request_received',
            'title' => 'New mentoring request',
            'message' => ($mentee?->display_name ?? 'A student').' asked for help with '.($this->mentoringRequest->subject?->name ?? 'a subject').'.',
            'url' => route('peer.mentoring.index'),
        ];
    }
}
