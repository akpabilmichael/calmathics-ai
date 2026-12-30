<?php

namespace App\Enums\Peer;

enum CertificateStatus: string
{
    case Issued = 'issued';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::Issued => 'Issued',
            self::Revoked => 'Revoked',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Issued => 'success',
            self::Revoked => 'danger',
        };
    }
}
