<?php

namespace App\Enums\Peer;

enum SessionRole: string
{
    case Mentor = 'mentor';
    case Mentee = 'mentee';

    public function label(): string
    {
        return match ($this) {
            self::Mentor => 'Mentor',
            self::Mentee => 'Mentee',
        };
    }
}
