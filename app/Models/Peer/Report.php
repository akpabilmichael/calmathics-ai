<?php

namespace App\Models\Peer;

use App\Enums\Peer\ReportCategory;
use App\Enums\Peer\ReportPriority;
use App\Enums\Peer\ReportStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    use HasFactory;

    protected $table = 'peer_reports';

    protected $fillable = [
        'reporter_id',
        'reported_user_id',
        'reportable_type',
        'reportable_id',
        'category',
        'details',
        'status',
        'priority',
        'resolved_by',
        'resolved_at',
        'resolution_notes',
    ];

    protected $casts = [
        'category' => ReportCategory::class,
        'status' => ReportStatus::class,
        'priority' => ReportPriority::class,
        'resolved_at' => 'datetime',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            ReportStatus::Open->value,
            ReportStatus::Reviewing->value,
        ]);
    }
}
