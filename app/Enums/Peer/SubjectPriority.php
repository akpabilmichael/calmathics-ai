<?php

namespace App\Enums\Peer;

enum SubjectPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'A little help',
            self::Medium => 'Some help',
            self::High => 'A lot of help',
        };
    }
}
