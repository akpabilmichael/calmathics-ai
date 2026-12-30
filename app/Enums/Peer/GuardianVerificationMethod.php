<?php

namespace App\Enums\Peer;

enum GuardianVerificationMethod: string
{
    case SelfDeclared = 'self_declared';
    case AdminVerified = 'admin_verified';

    public function label(): string
    {
        return match ($this) {
            self::SelfDeclared => 'Recorded by the student',
            self::AdminVerified => 'Verified by CalMathics',
        };
    }
}
