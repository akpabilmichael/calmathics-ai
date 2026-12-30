<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_school_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('active');
            $table->string('coordinator_name')->nullable();
            $table->string('coordinator_phone', 30)->nullable();
            $table->string('coordinator_email')->nullable();
            $table->date('enrolled_on')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status']);
        });

        Schema::create('time_trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type', 20)->default('combined');
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->string('venue')->nullable();
            $table->string('facilitator')->nullable();
            $table->string('status', 20)->default('planned');
            $table->unsignedInteger('teachers_expected')->default(0);
            $table->unsignedInteger('teachers_attended')->default(0);
            $table->unsignedInteger('students_target')->default(0);
            $table->string('public_token', 40)->unique();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_id', 'starts_at']);
            $table->index(['status']);
        });

        Schema::create('time_teacher_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->nullable()->constrained('time_trainings')->nullOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('participant_code', 30)->unique();
            $table->string('sex', 10)->nullable();
            $table->string('experience_band', 20)->nullable();
            $table->boolean('previous_training')->nullable();
            $table->text('previous_training_details')->nullable();
            $table->string('match_status', 20)->default('unmatched_pre');
            $table->string('label')->nullable();
            $table->timestamp('pre_completed_at')->nullable();
            $table->timestamp('post_completed_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'training_id']);
            $table->index(['match_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_teacher_participants');
        Schema::dropIfExists('time_trainings');
        Schema::dropIfExists('time_school_profiles');
    }
};
