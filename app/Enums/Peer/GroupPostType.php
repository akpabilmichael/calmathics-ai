<?php

namespace App\Enums\Peer;

enum GroupPostType: string
{
    case Discussion = 'discussion';
    case Announcement = 'announcement';
    case Resource = 'resource';

    public function label(): string
    {
        return match ($this) {
            self::Discussion => 'Discussion',
            self::Announcement => 'Announcement',
            self::Resource => 'Resource',
        };
    }
}
