<?php

namespace App\Enums\Peer;

enum QuestionStatus: string
{
    case Open = 'open';
    case Resolved = 'resolved';
    case Closed = 'closed';
    case Hidden = 'hidden';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Resolved => 'Resolved',
            self::Closed => 'Closed',
            self::Hidden => 'Hidden',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Open => 'info',
            self::Resolved => 'success',
            self::Closed => 'neutral',
            self::Hidden => 'danger',
        };
    }

    public function isVisible(): bool
    {
        return $this !== self::Hidden;
    }
}
