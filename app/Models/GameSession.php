<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameSession extends Model
{
    protected $fillable = [
        'user_id',
        'game_type',
        'subject',
        'class_level',
        'difficulty',
        'status',
        'score',
        'total_questions',
        'current_question_index',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(GameSessionQuestion::class);
    }
}
