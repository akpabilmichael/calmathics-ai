<?php

namespace App\Enums\Peer;

enum ReportPriority: string
{
    case Normal = 'normal';
    case Urgent = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'Normal',
            self::Urgent => 'Urgent',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Normal => 'neutral',
            self::Urgent => 'danger',
        };
    }
}
