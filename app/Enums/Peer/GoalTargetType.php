<?php

namespace App\Enums\Peer;

enum GoalTargetType: string
{
    case Sessions = 'sessions';
    case AcceptedAnswers = 'accepted_answers';
    case QuestionsAsked = 'questions_asked';
    case GroupPosts = 'group_posts';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Sessions => 'Completed mentoring sessions',
            self::AcceptedAnswers => 'Accepted answers',
            self::QuestionsAsked => 'Questions asked',
            self::GroupPosts => 'Study group posts',
            self::Custom => 'Custom progress',
        };
    }
}
