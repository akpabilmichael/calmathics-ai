<?php

namespace App\Enums\Peer;

enum GroupMemberStatus: string
{
    case Active = 'active';
    case Invited = 'invited';
    case Banned = 'banned';
    case Left = 'left';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Invited => 'Invited',
            self::Banned => 'Banned',
            self::Left => 'Left',
        };
    }
}
