<?php

namespace App\Notifications\Peer;

use App\Models\Peer\MentoringRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MentoringRequestAnswered extends Notification
{
    use Queueable;

    public function __construct(
        public MentoringRequest $mentoringRequest,
        public bool $accepted
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $mentor = $this->mentoringRequest->mentor?->peerProfile;

        return [
            'type' => 'mentoring_request_answered',
            'title' => $this->accepted ? 'Mentoring request accepted' : 'Mentoring request declined',
            'message' => $this->accepted
                ? ($mentor?->display_name ?? 'Your mentor').' accepted your request. Schedule your first session.'
                : ($mentor?->display_name ?? 'The mentor').' could not take this request.',
            'url' => route('peer.mentoring.index'),
        ];
    }
}
