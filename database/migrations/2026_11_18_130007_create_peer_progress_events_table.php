<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_progress_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 40);
            $table->foreignId('curriculum_subject_id')->nullable()->constrained('curriculum_subjects')->nullOnDelete();
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->integer('points')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index(['user_id', 'occurred_at'], 'peer_progress_user_time_index');
            $table->index(['type', 'occurred_at'], 'peer_progress_type_time_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_progress_events');
    }
};
