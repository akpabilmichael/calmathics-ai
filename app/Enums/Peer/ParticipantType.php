<?php

namespace App\Enums\Peer;

enum ParticipantType: string
{
    case Student = 'student';
    case TeacherSupporter = 'teacher_supporter';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Student',
            self::TeacherSupporter => 'Teacher supporter',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Student => 'An SHS student who can learn, ask questions and support peers.',
            self::TeacherSupporter => 'A teacher who volunteers to support learning and can apply to mentor.',
        };
    }
}
