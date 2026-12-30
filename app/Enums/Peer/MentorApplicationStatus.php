<?php

namespace App\Enums\Peer;

enum MentorApplicationStatus: string
{
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Assessment = 'assessment';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under review',
            self::Assessment => 'Assessment in progress',
            self::Approved => 'Approved',
            self::Rejected => 'Not approved',
            self::Withdrawn => 'Withdrawn',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Submitted, self::UnderReview, self::Assessment => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
            self::Withdrawn => 'neutral',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Submitted, self::UnderReview, self::Assessment], true);
    }
}
