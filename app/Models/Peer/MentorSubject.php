<?php

namespace App\Models\Peer;

use App\Enums\Peer\MentorSubjectStatus;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorSubject extends Model
{
    use HasFactory;

    protected $table = 'peer_mentor_subjects';

    protected $fillable = [
        'user_id',
        'peer_profile_id',
        'curriculum_subject_id',
        'status',
        'application_subject_id',
        'approved_by',
        'approved_at',
        'revoked_at',
        'notes',
    ];

    protected $casts = [
        'status' => MentorSubjectStatus::class,
        'approved_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function applicationSubject(): BelongsTo
    {
        return $this->belongsTo(MentorApplicationSubject::class, 'application_subject_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', MentorSubjectStatus::Approved->value);
    }
}
