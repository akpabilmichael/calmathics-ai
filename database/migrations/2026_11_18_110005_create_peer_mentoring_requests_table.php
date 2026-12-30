<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_mentoring_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->string('topic', 160);
            $table->text('message');
            $table->string('preferred_format', 20)->default('one_to_one');
            $table->json('preferred_times')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('responded_at')->nullable();
            $table->text('decline_reason')->nullable();
            $table->timestamps();

            $table->index(['mentor_id', 'status'], 'peer_requests_mentor_status_index');
            $table->index(['mentee_id', 'status'], 'peer_requests_mentee_status_index');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_mentoring_requests');
    }
};
