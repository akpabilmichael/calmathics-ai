<?php

namespace App\Enums\Peer;

enum GroupMemberRole: string
{
    case Owner = 'owner';
    case Moderator = 'moderator';
    case Member = 'member';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Moderator => 'Moderator',
            self::Member => 'Member',
        };
    }

    public function canModerate(): bool
    {
        return in_array($this, [self::Owner, self::Moderator], true);
    }
}
