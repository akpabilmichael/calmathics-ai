<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameChallenge extends Model
{
    protected $fillable = [
        'user_id',
        'game_name',
        'subject',
        'class_level',
        'score',
        'total_questions',
        'difficulty',
        'token',
        'views',
    ];

    /**
     * The user who created the challenge.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}