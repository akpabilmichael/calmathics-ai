<?php

namespace App\Enums\Peer;

enum SessionStatus: string
{
    case Scheduled = 'scheduled';
    case AwaitingConfirmation = 'awaiting_confirmation';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';
    case Disputed = 'disputed';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'Scheduled',
            self::AwaitingConfirmation => 'Awaiting confirmation',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
            self::NoShow => 'No show',
            self::Disputed => 'Disputed',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Scheduled => 'info',
            self::AwaitingConfirmation => 'warning',
            self::Completed => 'success',
            self::Cancelled, self::NoShow => 'danger',
            self::Disputed => 'warning',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Scheduled, self::AwaitingConfirmation], true);
    }
}
