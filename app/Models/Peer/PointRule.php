<?php

namespace App\Models\Peer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PointRule extends Model
{
    use HasFactory;

    protected $table = 'peer_point_rules';

    protected $fillable = [
        'key',
        'label',
        'description',
        'points',
        'daily_cap',
        'is_active',
        'conditions',
    ];

    protected $casts = [
        'points' => 'integer',
        'daily_cap' => 'integer',
        'is_active' => 'boolean',
        'conditions' => 'array',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'rule_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
