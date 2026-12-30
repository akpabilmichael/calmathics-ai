<?php

namespace App\Models\Peer;

use App\Enums\Peer\ResourceType;
use App\Models\CurriculumContent;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resource extends Model
{
    use HasFactory;

    protected $table = 'peer_resources';

    protected $fillable = [
        'created_by',
        'curriculum_subject_id',
        'curriculum_content_id',
        'title',
        'description',
        'type',
        'url',
        'is_approved',
        'is_active',
    ];

    protected $casts = [
        'type' => ResourceType::class,
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(CurriculumContent::class, 'curriculum_content_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVisible($query)
    {
        return $query->approved()->active();
    }
}
