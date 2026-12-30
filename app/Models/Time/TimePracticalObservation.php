<?php

namespace App\Models\Time;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimePracticalObservation extends Model
{
    use HasFactory;

    protected $table = 'time_practical_observations';

    protected $fillable = [
        'student_assessment_id',
        'school_id',
        'observed_on',
        'observer_name',
        'competency_key',
        'rating',
        'notes',
    ];

    protected $casts = [
        'observed_on' => 'date',
        'rating' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(TimeStudentAssessment::class, 'student_assessment_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
