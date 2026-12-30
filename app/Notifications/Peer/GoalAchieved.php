<?php

namespace App\Notifications\Peer;

use App\Models\Peer\LearningGoal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GoalAchieved extends Notification
{
    use Queueable;

    public function __construct(public LearningGoal $goal)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'goal_achieved',
            'title' => 'Learning goal achieved',
            'message' => 'You achieved your goal: "'.$this->goal->title.'".',
            'url' => route('peer.achievements.index'),
        ];
    }
}
