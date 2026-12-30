<?php

namespace App\Enums\Peer;

enum GoalStatus: string
{
    case Active = 'active';
    case Achieved = 'achieved';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Achieved => 'Achieved',
            self::Archived => 'Archived',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Active => 'info',
            self::Achieved => 'success',
            self::Archived => 'neutral',
        };
    }
}
