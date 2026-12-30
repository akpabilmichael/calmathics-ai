<?php

namespace App\Enums\Peer;

enum MentorApplicationSubjectStatus: string
{
    case Requested = 'requested';
    case AssessmentPending = 'assessment_pending';
    case AssessmentCompleted = 'assessment_completed';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Requested',
            self::AssessmentPending => 'Awaiting manual assessment',
            self::AssessmentCompleted => 'Assessment completed',
            self::Approved => 'Approved',
            self::Rejected => 'Not approved',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Requested, self::AssessmentPending, self::AssessmentCompleted => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
        };
    }
}
