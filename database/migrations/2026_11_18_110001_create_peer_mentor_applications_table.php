<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_mentor_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('peer_profile_id')->constrained('peer_profiles')->cascadeOnDelete();
            $table->text('motivation');
            $table->text('academic_strengths');
            $table->text('experience')->nullable();
            $table->json('availability')->nullable();
            $table->string('status', 30)->default('submitted');
            $table->unsignedSmallInteger('attempts')->default(1);
            $table->string('assessment_method', 30)->nullable();
            $table->decimal('assessment_score', 5, 2)->nullable();
            $table->boolean('assessment_passed')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('decision_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at'], 'peer_mentor_apps_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_mentor_applications');
    }
};
