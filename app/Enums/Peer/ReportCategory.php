<?php

namespace App\Enums\Peer;

enum ReportCategory: string
{
    case Harassment = 'harassment';
    case InappropriateContent = 'inappropriate_content';
    case Impersonation = 'impersonation';
    case Spam = 'spam';
    case SafetyConcern = 'safety_concern';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Harassment => 'Harassment or bullying',
            self::InappropriateContent => 'Inappropriate content',
            self::Impersonation => 'Impersonation',
            self::Spam => 'Spam or advertising',
            self::SafetyConcern => 'Safety concern',
            self::Other => 'Something else',
        };
    }

    public function isUrgent(): bool
    {
        return in_array($this, [self::Harassment, self::SafetyConcern], true);
    }
}
