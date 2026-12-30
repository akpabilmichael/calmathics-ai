<?php

namespace App\Enums\Peer;

enum ProgressEventType: string
{
    case SessionCompleted = 'session_completed';
    case FeedbackGiven = 'feedback_given';
    case AcceptedAnswer = 'accepted_answer';
    case HelpfulAnswer = 'helpful_answer';
    case BadgeAwarded = 'badge_awarded';
    case CertificateIssued = 'certificate_issued';
    case GroupJoined = 'group_joined';
    case QuestionAsked = 'question_asked';
    case AnswerPosted = 'answer_posted';
    case GoalAchieved = 'goal_achieved';
    case PointsAwarded = 'points_awarded';

    public function label(): string
    {
        return match ($this) {
            self::SessionCompleted => 'Session completed',
            self::FeedbackGiven => 'Feedback given',
            self::AcceptedAnswer => 'Answer accepted',
            self::HelpfulAnswer => 'Helpful answer',
            self::BadgeAwarded => 'Badge awarded',
            self::CertificateIssued => 'Certificate issued',
            self::GroupJoined => 'Joined a study group',
            self::QuestionAsked => 'Question asked',
            self::AnswerPosted => 'Answer posted',
            self::GoalAchieved => 'Goal achieved',
            self::PointsAwarded => 'Points awarded',
        };
    }
}
