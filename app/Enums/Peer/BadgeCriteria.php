<?php

namespace App\Enums\Peer;

enum BadgeCriteria: string
{
    case SessionsCompleted = 'sessions_completed';
    case AcceptedAnswers = 'accepted_answers';
    case HelpfulAnswers = 'helpful_answers';
    case Rating = 'rating';
    case GroupPosts = 'group_posts';
    case Points = 'points';

    public function label(): string
    {
        return match ($this) {
            self::SessionsCompleted => 'Completed sessions',
            self::AcceptedAnswers => 'Accepted answers',
            self::HelpfulAnswers => 'Agreements',
            self::Rating => 'Mentor rating',
            self::GroupPosts => 'Group posts',
            self::Points => 'Points',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SessionsCompleted => 'Number of completed and confirmed mentoring sessions.',
            self::AcceptedAnswers => 'Number of answers accepted by question askers.',
            self::HelpfulAnswers => 'Total agreements received on public discussion answers.',
            self::Rating => 'Mentor rating threshold, stored as rating x 10 (e.g. 45 = 4.5).',
            self::GroupPosts => 'Number of visible study group posts.',
            self::Points => 'Current points balance.',
        };
    }
}
