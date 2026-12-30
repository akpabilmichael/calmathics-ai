<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_mentoring_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('relationship_id')->nullable()->constrained('peer_mentoring_relationships')->nullOnDelete();
            $table->foreignId('request_id')->nullable()->constrained('peer_mentoring_requests')->nullOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->string('title', 160);
            $table->text('agenda')->nullable();
            $table->timestamp('scheduled_start_at');
            $table->timestamp('scheduled_end_at');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->string('format', 20)->default('one_to_one');
            $table->string('status', 25)->default('scheduled');
            $table->timestamp('mentor_confirmed_at')->nullable();
            $table->timestamp('mentee_confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['mentor_id', 'scheduled_start_at'], 'peer_sessions_mentor_time_index');
            $table->index(['relationship_id', 'status'], 'peer_sessions_relationship_status_index');
            $table->index(['status', 'scheduled_start_at'], 'peer_sessions_status_time_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_mentoring_sessions');
    }
};
