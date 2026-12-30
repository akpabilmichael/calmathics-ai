<?php

namespace App\Models;

use App\Models\Time\TimeSchoolProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'region_id',
        'district',
        'ownership',
        'gender',
        'is_active',
        'is_verified',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function peerProfiles(): HasMany
    {
        return $this->hasMany(Peer\PeerProfile::class);
    }

    public function timeProfile(): HasOne
    {
        return $this->hasOne(TimeSchoolProfile::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeSearch($query, ?string $term)
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function ($query) use ($term) {
            $query->where('name', 'like', "%{$term}%")
                ->orWhere('district', 'like', "%{$term}%");
        });
    }

    public function locationLabel(): string
    {
        return collect([$this->district, $this->region?->name])
            ->filter()
            ->implode(', ');
    }
}
