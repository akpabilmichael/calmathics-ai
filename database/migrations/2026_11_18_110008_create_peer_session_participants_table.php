<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_session_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('peer_mentoring_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('mentee');
            $table->boolean('attended')->default(false);
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            $table->unique(['session_id', 'user_id'], 'peer_session_participant_unique');
            $table->index(['user_id', 'created_at'], 'peer_session_participant_user_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_session_participants');
    }
};
