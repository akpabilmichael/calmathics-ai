<?php

namespace App\Enums\Peer;

enum ContentStatus: string
{
    case Visible = 'visible';
    case Hidden = 'hidden';

    public function label(): string
    {
        return match ($this) {
            self::Visible => 'Visible',
            self::Hidden => 'Hidden',
        };
    }

    public function isVisible(): bool
    {
        return $this === self::Visible;
    }
}
