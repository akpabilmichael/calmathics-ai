<?php

namespace App\Enums\Peer;

enum MentoringRequestStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Accepted => 'Accepted',
            self::Declined => 'Declined',
            self::Cancelled => 'Cancelled',
            self::Expired => 'Expired',
            self::Completed => 'Completed',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Accepted, self::Completed => 'success',
            self::Declined, self::Expired => 'danger',
            self::Cancelled => 'neutral',
        };
    }

    public function isOpen(): bool
    {
        return $this === self::Pending;
    }
}
