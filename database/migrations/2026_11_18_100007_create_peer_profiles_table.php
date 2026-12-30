<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('participant_type', 30)->default('student');
            $table->string('display_name', 60);
            $table->string('handle', 30)->unique();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('shs_level', 20)->nullable();
            $table->foreignId('academic_programme_id')->nullable()->constrained()->nullOnDelete();

            $table->text('date_of_birth')->nullable();
            $table->text('bio')->nullable();
            $table->json('availability_preferences')->nullable();

            $table->string('participation_status', 30)->default('pending_consent');
            $table->string('school_verification_status', 30)->default('unverified');
            $table->timestamp('school_verified_at')->nullable();
            $table->foreignId('school_verified_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('mentor_status', 30)->default('none');
            $table->string('mentor_headline', 120)->nullable();
            $table->text('mentor_bio')->nullable();
            $table->boolean('is_accepting_requests')->default(false);
            $table->unsignedSmallInteger('max_mentees')->default(5);
            $table->unsignedInteger('sessions_completed')->default(0);
            $table->decimal('rating_avg', 3, 2)->nullable();
            $table->unsignedInteger('rating_count')->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('suspended_at')->nullable();

            $table->integer('points_balance')->default(0);
            $table->timestamp('onboarding_completed_at')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->json('settings')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'participation_status'], 'peer_profiles_school_status_index');
            $table->index(['region_id', 'participation_status'], 'peer_profiles_region_status_index');
            $table->index(['mentor_status', 'is_accepting_requests'], 'peer_profiles_mentor_discovery_index');
            $table->index(['participation_status', 'school_verification_status'], 'peer_profiles_safety_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_profiles');
    }
};
