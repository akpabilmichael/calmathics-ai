<?php

namespace App\Enums\Peer;

enum SchoolGender: string
{
    case Mixed = 'mixed';
    case Boys = 'boys';
    case Girls = 'girls';

    public function label(): string
    {
        return match ($this) {
            self::Mixed => 'Mixed',
            self::Boys => 'Boys',
            self::Girls => 'Girls',
        };
    }
}
