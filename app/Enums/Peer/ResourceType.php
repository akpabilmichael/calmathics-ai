<?php

namespace App\Enums\Peer;

enum ResourceType: string
{
    case Textbook = 'textbook';
    case Calculator = 'calculator';
    case Ai = 'ai';
    case Game = 'game';
    case Link = 'link';
    case Guidance = 'guidance';

    public function label(): string
    {
        return match ($this) {
            self::Textbook => 'Textbook',
            self::Calculator => 'Calculator',
            self::Ai => 'CalMathics AI',
            self::Game => 'Learning game',
            self::Link => 'Link',
            self::Guidance => 'Guidance',
        };
    }
}
