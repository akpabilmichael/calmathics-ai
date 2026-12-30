<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_questions', function (Blueprint $table) {
            $table->id();

            // Which game this question belongs to
            $table->string('game_type');

            // Mathematics topic
            $table->string('topic')->nullable();

            // easy, medium, or hard
            $table->string('difficulty')->default('easy');

            // Main question shown to the student
            $table->text('question');

            // Answer choices stored as JSON
            $table->json('options')->nullable();

            // Correct answer
            $table->string('correct_answer');

            // Explanation shown after answering
            $table->text('explanation')->nullable();

            // Calculator buttons needed for the procedure
            $table->json('button_sequence')->nullable();

            // Allows us to temporarily disable questions
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_questions');
    }
};