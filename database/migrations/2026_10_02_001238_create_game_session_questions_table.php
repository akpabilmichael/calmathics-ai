<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_session_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('game_session_id')
                ->constrained('game_sessions')
                ->cascadeOnDelete();

            $table->foreignId('game_question_id')
                ->constrained('game_questions')
                ->cascadeOnDelete();

            $table->unsignedInteger('question_order');

            $table->text('student_answer')
                ->nullable();

            $table->boolean('is_correct')
                ->nullable();

            $table->unsignedInteger('time_taken_seconds')
                ->nullable();

            $table->timestamp('answered_at')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'game_session_id',
                'game_question_id',
            ]);

            $table->index([
                'game_session_id',
                'question_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_session_questions');
    }
};