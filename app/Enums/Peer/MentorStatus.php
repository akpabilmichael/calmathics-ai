<?php

namespace App\Enums\Peer;

enum MentorStatus: string
{
    case None = 'none';
    case Applicant = 'applicant';
    case Assessment = 'assessment';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Suspended = 'suspended';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::None => 'Not a mentor',
            self::Applicant => 'Mentor application submitted',
            self::Assessment => 'Mentor assessment in progress',
            self::Approved => 'Approved mentor',
            self::Rejected => 'Mentor application not approved',
            self::Suspended => 'Mentor status suspended',
            self::Revoked => 'Mentor status revoked',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::None => 'neutral',
            self::Applicant, self::Assessment => 'warning',
            self::Approved => 'success',
            self::Rejected, self::Suspended, self::Revoked => 'danger',
        };
    }

    public function isApproved(): bool
    {
        return $this === self::Approved;
    }
}
