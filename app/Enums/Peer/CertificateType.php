<?php

namespace App\Enums\Peer;

enum CertificateType: string
{
    case MentorHours = 'mentor_hours';
    case OutstandingMentor = 'outstanding_mentor';
    case Participation = 'participation';

    public function label(): string
    {
        return match ($this) {
            self::MentorHours => 'Mentor hours',
            self::OutstandingMentor => 'Outstanding peer mentor',
            self::Participation => 'Participation',
        };
    }
}
