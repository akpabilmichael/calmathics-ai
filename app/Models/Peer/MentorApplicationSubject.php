<?php

namespace App\Models\Peer;

use App\Enums\Peer\MentorApplicationSubjectStatus;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorApplicationSubject extends Model
{
    use HasFactory;

    protected $table = 'peer_mentor_application_subjects';

    protected $fillable = [
        'peer_mentor_application_id',
        'curriculum_subject_id',
        'status',
        'method',
        'score',
        'assessed_by',
        'assessed_at',
        'notes',
    ];

    protected $casts = [
        'status' => MentorApplicationSubjectStatus::class,
        'score' => 'decimal:2',
        'assessed_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MentorApplication::class, 'peer_mentor_application_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
