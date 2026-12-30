<?php

namespace App\Models\Peer;

use App\Models\CurriculumSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubjectInterest extends Model
{
    use HasFactory;

    protected $table = 'peer_subject_interests';

    protected $fillable = [
        'peer_profile_id',
        'curriculum_subject_id',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }
}
