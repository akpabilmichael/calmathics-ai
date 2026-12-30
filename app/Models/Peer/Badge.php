<?php

namespace App\Models\Peer;

use App\Enums\Peer\BadgeCriteria;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    use HasFactory;

    protected $table = 'peer_badges';

    protected $fillable = [
        'key',
        'name',
        'description',
        'icon',
        'criteria_type',
        'criteria_value',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'criteria_type' => BadgeCriteria::class,
        'criteria_value' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function awards(): HasMany
    {
        return $this->hasMany(BadgeAward::class, 'badge_id');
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
