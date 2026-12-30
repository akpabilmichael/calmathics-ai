<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('game_type');

            $table->string('subject');

            $table->string('class_level');

            $table->string('difficulty');

            $table->unsignedInteger('total_questions')
                ->default(10);

            $table->unsignedInteger('score')
                ->default(0);

            $table->string('status')
                ->default('in_progress');

            $table->timestamp('started_at')
                ->nullable();

            $table->timestamp('completed_at')
                ->nullable();

            $table->timestamps();

            $table->index([
                'user_id',
                'game_type',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};