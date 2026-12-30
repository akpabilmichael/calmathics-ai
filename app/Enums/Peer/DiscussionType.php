<?php

namespace App\Enums\Peer;

enum DiscussionType: string
{
    case Question = 'question';
    case Thought = 'thought';
    case Motivation = 'motivation';

    public function label(): string
    {
        return match ($this) {
            self::Question => 'Question',
            self::Thought => 'Thought',
            self::Motivation => 'Motivation',
        };
    }

    public function composerLabel(): string
    {
        return match ($this) {
            self::Question => 'Ask a question',
            self::Thought => 'Share a thought',
            self::Motivation => 'Motivate others',
        };
    }

    public function feedLabel(): string
    {
        return match ($this) {
            self::Question => 'asked',
            self::Thought => 'shared a thought',
            self::Motivation => 'shared motivation',
        };
    }

    public function answerLabel(): string
    {
        return $this === self::Question ? 'Answer' : 'Reply';
    }

    public function answersLabel(): string
    {
        return $this === self::Question ? 'Answers' : 'Replies';
    }

    public function tone(): string
    {
        return match ($this) {
            self::Question => 'info',
            self::Thought => 'neutral',
            self::Motivation => 'gold',
        };
    }
}
