<?php

namespace App\Models\Time;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeReport extends Model
{
    use HasFactory;

    protected $table = 'time_reports';

    protected $fillable = [
        'type',
        'report_style',
        'school_id',
        'title',
        'period_start',
        'period_end',
        'include_teachers',
        'include_students',
        'partner_ids',
        'status',
        'data_snapshot',
        'ai_sections',
        'ai_status',
        'ai_model',
        'ai_generated_at',
        'ai_reviewed_by',
        'finalised_at',
        'pdf_path',
        'docx_path',
        'created_by',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'include_teachers' => 'boolean',
        'include_students' => 'boolean',
        'partner_ids' => 'array',
        'data_snapshot' => 'array',
        'ai_sections' => 'array',
        'ai_generated_at' => 'datetime',
        'finalised_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ai_reviewed_by');
    }

    public function isFinalised(): bool
    {
        return $this->status === 'finalised';
    }

    public function isTechnical(): bool
    {
        return ($this->report_style ?? 'technical') === 'technical';
    }

    public function styleLabel(): string
    {
        return $this->isTechnical() ? 'Technical report' : 'Non-technical report';
    }

    public function basisLabel(): string
    {
        return match (true) {
            $this->include_teachers && $this->include_students => 'Teacher and student findings',
            $this->include_teachers => 'Teacher findings only',
            $this->include_students => 'Student findings only',
            default => 'Overview only',
        };
    }

    public function typeLabel(): string
    {
        return $this->type === 'school' ? 'Individual school report' : 'Overall TiME programme report';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'data_ready' => 'Data ready',
            'finalised' => 'Finalised',
            default => ucfirst((string) $this->status),
        };
    }

    public function periodLabel(): string
    {
        if (! $this->period_start && ! $this->period_end) {
            return 'All recorded assessments';
        }

        $start = $this->period_start?->format('j M Y') ?? 'Start';
        $end = $this->period_end?->format('j M Y') ?? 'Present';

        return $start.' – '.$end;
    }

    public function partners()
    {
        $ids = $this->partner_ids ?? [];

        if ($ids === []) {
            return collect();
        }

        return TimePartner::query()->whereIn('id', $ids)->ordered()->get();
    }
}
