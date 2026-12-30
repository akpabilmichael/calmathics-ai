<?php

namespace App\Enums\Peer;

enum SchoolVerificationStatus: string
{
    case Unverified = 'unverified';
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Unverified => 'Not yet verified',
            self::Pending => 'Verification under review',
            self::Verified => 'School verified',
            self::Rejected => 'Verification not accepted',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Unverified => 'neutral',
            self::Pending => 'warning',
            self::Verified => 'success',
            self::Rejected => 'danger',
        };
    }

    public function isVerified(): bool
    {
        return $this === self::Verified;
    }
}
