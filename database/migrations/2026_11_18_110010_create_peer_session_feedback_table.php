<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_session_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('peer_mentoring_sessions')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 20);
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('helpful')->nullable();
            $table->text('comments')->nullable();
            $table->timestamps();

            $table->unique(['session_id', 'author_id'], 'peer_session_feedback_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_session_feedback');
    }
};
