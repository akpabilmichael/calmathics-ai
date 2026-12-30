<?php

namespace App\Enums\Peer;

enum GroupStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Archived => 'Archived',
            self::Suspended => 'Suspended',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Archived => 'neutral',
            self::Suspended => 'danger',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }
}
