<?php

namespace App\Enums\Peer;

enum SchoolOwnership: string
{
    case Public = 'public';
    case Private = 'private';
    case Mission = 'mission';
    case Technical = 'technical';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Public',
            self::Private => 'Private',
            self::Mission => 'Mission',
            self::Technical => 'Technical',
            self::Other => 'Other',
        };
    }
}
