<?php

namespace App\Enums\Peer;

enum ShsLevel: string
{
    case PreShs = 'pre_shs';
    case Shs1 = 'shs_1';
    case Shs2 = 'shs_2';
    case Shs3 = 'shs_3';

    public function label(): string
    {
        return match ($this) {
            self::PreShs => 'Pre-SHS',
            self::Shs1 => 'SHS 1',
            self::Shs2 => 'SHS 2',
            self::Shs3 => 'SHS 3',
        };
    }

    public function rank(): int
    {
        return match ($this) {
            self::PreShs => 0,
            self::Shs1 => 1,
            self::Shs2 => 2,
            self::Shs3 => 3,
        };
    }
}
