<?php

namespace App\Models\Peer;

use App\Enums\Peer\MentorApplicationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentorApplication extends Model
{
    use HasFactory;

    protected $table = 'peer_mentor_applications';

    protected $fillable = [
        'user_id',
        'peer_profile_id',
        'motivation',
        'academic_strengths',
        'experience',
        'availability',
        'status',
        'attempts',
        'assessment_method',
        'assessment_score',
        'assessment_passed',
        'reviewed_by',
        'reviewed_at',
        'decision_notes',
        'rejection_reason',
        'submitted_at',
    ];

    protected $casts = [
        'availability' => 'array',
        'status' => MentorApplicationStatus::class,
        'attempts' => 'integer',
        'assessment_score' => 'decimal:2',
        'assessment_passed' => 'boolean',
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(MentorApplicationSubject::class, 'peer_mentor_application_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            MentorApplicationStatus::Submitted->value,
            MentorApplicationStatus::UnderReview->value,
            MentorApplicationStatus::Assessment->value,
        ]);
    }
}
