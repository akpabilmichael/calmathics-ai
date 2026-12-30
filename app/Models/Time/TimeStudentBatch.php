<?php

namespace App\Models\Time;

use App\Models\AcademicProgramme;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeStudentBatch extends Model
{
    use HasFactory;

    protected $table = 'time_student_batches';

    protected $fillable = [
        'school_id',
        'academic_programme_id',
        'level',
        'assessment_date',
        'expected_count',
        'entered_by',
        'notes',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'expected_count' => 'integer',
    ];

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

    public function assessments(): HasMany
    {
        return $this->hasMany(TimeStudentAssessment::class, 'batch_id');
    }
}
