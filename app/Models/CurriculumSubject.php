<?php

namespace App\Models;

use App\Models\Peer\LearningNeed;
use App\Models\Peer\Question;
use App\Models\Peer\Resource;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\SubjectInterest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function levels(): HasMany
    {
        return $this->hasMany(CurriculumLevel::class);
    }

    public function peerInterests(): HasMany
    {
        return $this->hasMany(SubjectInterest::class);
    }

    public function peerLearningNeeds(): HasMany
    {
        return $this->hasMany(LearningNeed::class);
    }

    public function peerQuestions(): HasMany
    {
        return $this->hasMany(Question::class, 'curriculum_subject_id');
    }

    public function peerStudyGroups(): HasMany
    {
        return $this->hasMany(StudyGroup::class, 'curriculum_subject_id');
    }

    public function peerResources(): HasMany
    {
        return $this->hasMany(Resource::class, 'curriculum_subject_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
