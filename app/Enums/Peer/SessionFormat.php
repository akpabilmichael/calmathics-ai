<?php

namespace App\Enums\Peer;

enum SessionFormat: string
{
    case OneToOne = 'one_to_one';
    case Group = 'group';

    public function label(): string
    {
        return match ($this) {
            self::OneToOne => 'One-to-one',
            self::Group => 'Group',
        };
    }
}
