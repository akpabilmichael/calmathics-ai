<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_mentor_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peer_profile_id')->constrained('peer_profiles')->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->string('status', 20)->default('approved');
            $table->foreignId('application_subject_id')->nullable()->constrained('peer_mentor_application_subjects')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(
                ['user_id', 'curriculum_subject_id'],
                'peer_mentor_subject_unique'
            );
            $table->index(['curriculum_subject_id', 'status'], 'peer_mentor_subject_discovery_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_mentor_subjects');
    }
};
