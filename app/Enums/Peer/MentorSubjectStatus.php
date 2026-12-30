<?php

namespace App\Enums\Peer;

enum MentorSubjectStatus: string
{
    case Approved = 'approved';
    case Suspended = 'suspended';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::Approved => 'Approved',
            self::Suspended => 'Suspended',
            self::Revoked => 'Revoked',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Approved => 'success',
            self::Suspended => 'warning',
            self::Revoked => 'danger',
        };
    }
}
