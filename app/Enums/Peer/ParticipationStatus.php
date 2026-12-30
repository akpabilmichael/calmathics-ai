<?php

namespace App\Enums\Peer;

enum ParticipationStatus: string
{
    case PendingConsent = 'pending_consent';
    case Active = 'active';
    case Restricted = 'restricted';
    case Suspended = 'suspended';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::PendingConsent => 'Awaiting guardian consent',
            self::Active => 'Active',
            self::Restricted => 'Restricted',
            self::Suspended => 'Suspended',
            self::Withdrawn => 'Withdrawn',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::PendingConsent => 'warning',
            self::Active => 'success',
            self::Restricted => 'warning',
            self::Suspended => 'danger',
            self::Withdrawn => 'neutral',
        };
    }

    public function canParticipate(): bool
    {
        return $this === self::Active;
    }
}
