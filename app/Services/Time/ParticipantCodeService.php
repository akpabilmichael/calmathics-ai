<?php

namespace App\Services\Time;

use App\Models\School;
use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeTeacherParticipant;
use Illuminate\Support\Str;

class ParticipantCodeService
{
    /**
     * Ambiguous characters are removed so codes are easy to read from a
     * printed slip or a phone screenshot.
     */
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function teacher(int $schoolId): string
    {
        return $this->make($this->schoolPrefix($schoolId), $schoolId, TimeTeacherParticipant::class, 'participant_code');
    }

    public function student(int $schoolId): string
    {
        return $this->make('STU', $schoolId, TimeStudentAssessment::class, 'response_code');
    }

    /**
     * Use the first three letters of the school name, e.g. Opoku Ware SHS
     * produces OPO. Schools with unusable names fall back to TCH.
     */
    private function schoolPrefix(int $schoolId): string
    {
        $school = School::query()->find($schoolId);
        $letters = preg_replace('/[^A-Za-z]/', '', Str::ascii((string) $school?->name)) ?: 'TCH';
        $prefix = strtoupper(substr($letters, 0, 3));

        return str_pad($prefix, 3, 'X');
    }

    private function make(string $prefix, int $schoolId, string $model, string $column): string
    {
        do {
            $random = '';

            for ($i = 0; $i < 4; $i++) {
                $random .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
            }

            $code = sprintf('%s-%s-%04d-%s', $prefix, now()->format('y'), $schoolId, $random);
        } while ($model::query()->where($column, $code)->exists());

        return $code;
    }
}
