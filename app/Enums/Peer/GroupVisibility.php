<?php

namespace App\Enums\Peer;

enum GroupVisibility: string
{
    case Public = 'public';
    case InviteOnly = 'invite_only';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Public',
            self::InviteOnly => 'Invite only',
        };
    }
}
