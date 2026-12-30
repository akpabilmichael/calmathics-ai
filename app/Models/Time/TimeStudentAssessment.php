<?php

namespace App\Models\Time;

use App\Models\AcademicProgramme;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeStudentAssessment extends Model
{
    use HasFactory;

    protected $table = 'time_student_assessments';

    protected $fillable = [
        'batch_id',
        'school_id',
        'academic_programme_id',
        'level',
        'sex',
        'response_code',
        'started_level',
        'still_using_shs1_calculator',
        'calculator_fate',
        'current_calculator_model',
        'wassce_calculator_model',
        'wassce_section',
        'competency_1',
        'competency_2',
        'competency_3',
        'competency_4',
        'competency_5',
        'competency_6',
        'competency_7',
        'competency_8',
        'competency_9',
        'competency_10',
        'competency_11',
        'competency_12',
        'competency_13',
        'competency_14',
        'competency_15',
        'competency_16',
        'competency_17',
        'competency_18',
        'competency_19',
        'competency_20',
        'competency_21',
        'competency_22',
        'competency_23',
        'competency_24',
        'competency_25',
        'assessment_date',
        'source',
        'row_hash',
        'entered_by',
        'extra',
    ];

    protected $casts = [
        'still_using_shs1_calculator' => 'boolean',
        'assessment_date' => 'date',
        'extra' => 'array',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TimeStudentBatch::class, 'batch_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(AcademicProgramme::class, 'academic_programme_id');
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function competencyValues(): array
    {
        $values = [];

        foreach (config('time.student.competencies', []) as $number => $competency) {
            $values[$number] = $this->{$competency['key']};
        }

        return $values;
    }
}
