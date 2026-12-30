<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_mentoring_relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mentee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->foreignId('request_id')->nullable()->constrained('peer_mentoring_requests')->nullOnDelete();
            $table->string('status', 20)->default('active');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->index(['mentor_id', 'status'], 'peer_relationships_mentor_status_index');
            $table->index(['mentee_id', 'status'], 'peer_relationships_mentee_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_mentoring_relationships');
    }
};
