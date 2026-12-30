<?php

namespace App\Models\Time;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeTeacherAssessment extends Model
{
    use HasFactory;

    protected $table = 'time_teacher_assessments';

    protected $fillable = [
        'participant_id',
        'school_id',
        'training_id',
        'phase',
        'instrument_version',
        'calculator_models',
        'student_access_band',
        'wassce_contribution_band',
        'wassce_section',
        'dependence_attitude',
        'cheating_attitude',
        'textbook_awareness',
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
        'training_relevance',
        'training_practical',
        'training_useful_apps',
        'training_support',
        'extra',
        'submitted_at',
    ];

    protected $casts = [
        'calculator_models' => 'array',
        'extra' => 'array',
        'submitted_at' => 'datetime',
        'dependence_attitude' => 'integer',
        'cheating_attitude' => 'integer',
        'training_relevance' => 'integer',
        'training_practical' => 'integer',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(TimeTeacherParticipant::class, 'participant_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(TimeTraining::class, 'training_id');
    }

    public function competencyValues(): array
    {
        $values = [];

        foreach (config('time.teacher.competencies', []) as $number => $competency) {
            $values[$number] = $this->{$competency['key']};
        }

        return $values;
    }
}
