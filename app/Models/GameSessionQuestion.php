<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameSessionQuestion extends Model
{
    protected $fillable = [
        'game_session_id',
        'game_question_id',
        'question_order',
        'student_answer',
        'is_correct',
        'time_taken_seconds',
        'answered_at',
    ];

    protected $casts = [
        'question_order' => 'integer',
        'is_correct' => 'boolean',
        'time_taken_seconds' => 'integer',
        'answered_at' => 'datetime',
    ];

    /**
     * The game session this question belongs to.
     */
    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    /**
     * The question from the main question bank.
     */
    public function gameQuestion(): BelongsTo
    {
        return $this->belongsTo(GameQuestion::class);
    }
}