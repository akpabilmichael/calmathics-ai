<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameQuestion extends Model
{
    protected $fillable = [
        'game_type',
        'subject',
        'class_level',
        'curriculum_content_id',
        'topic',
        'difficulty',
        'question',
        'options',
        'correct_answer',
        'explanation',
        'source_guidance',
        'button_sequence',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'button_sequence' => 'array',
        'is_active' => 'boolean',
    ];
}