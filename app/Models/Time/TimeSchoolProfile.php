<?php

namespace App\Models\Time;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class TimeSchoolProfile extends Model
{
    use HasFactory;

    protected $table = 'time_school_profiles';

    protected $fillable = [
        'school_id',
        'status',
        'pre_assessment_open',
        'post_assessment_open',
        'logo_path',
        'coordinator_name',
        'coordinator_phone',
        'coordinator_email',
        'enrolled_on',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'enrolled_on' => 'date',
        'pre_assessment_open' => 'boolean',
        'post_assessment_open' => 'boolean',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(TimeTraining::class, 'school_id', 'school_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePreOpen($query)
    {
        return $query->where('pre_assessment_open', true);
    }

    public function scopePostOpen($query)
    {
        return $query->where('post_assessment_open', true);
    }

    public function logoUrl(): ?string
    {
        if (blank($this->logo_path) || ! Storage::disk('public')->exists($this->logo_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->logo_path);
    }

    public function logoAbsolutePath(): ?string
    {
        if (blank($this->logo_path)) {
            return null;
        }

        $path = Storage::disk('public')->path($this->logo_path);

        return is_file($path) ? $path : null;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'active' => 'Active',
            'paused' => 'Paused',
            'completed' => 'Completed',
            default => ucfirst((string) $this->status),
        };
    }
}
