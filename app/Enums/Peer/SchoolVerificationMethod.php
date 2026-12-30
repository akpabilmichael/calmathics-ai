<?php

namespace App\Enums\Peer;

enum SchoolVerificationMethod: string
{
    case Document = 'document';
    case AdminManual = 'admin_manual';

    public function label(): string
    {
        return match ($this) {
            self::Document => 'School document',
            self::AdminManual => 'Checked by CalMathics',
        };
    }
}
