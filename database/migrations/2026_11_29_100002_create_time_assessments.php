<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_teacher_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('time_teacher_participants')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('training_id')->nullable()->constrained('time_trainings')->nullOnDelete();
            $table->string('phase', 10);
            $table->string('instrument_version', 10)->default('1.0');
            $table->json('calculator_models')->nullable();
            $table->string('student_access_band', 20)->nullable();
            $table->string('wassce_contribution_band', 20)->nullable();
            $table->string('wassce_section', 20)->nullable();
            $table->unsignedTinyInteger('dependence_attitude')->nullable();
            $table->unsignedTinyInteger('cheating_attitude')->nullable();
            $table->string('textbook_awareness', 30)->nullable();

            for ($i = 1; $i <= 11; $i++) {
                $table->unsignedTinyInteger('competency_'.$i)->nullable();
            }

            $table->unsignedTinyInteger('training_relevance')->nullable();
            $table->unsignedTinyInteger('training_practical')->nullable();
            $table->text('training_useful_apps')->nullable();
            $table->text('training_support')->nullable();
            $table->json('extra')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['participant_id', 'phase']);
            $table->index(['school_id', 'phase']);
            $table->index(['training_id', 'phase']);
        });

        Schema::create('time_student_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_programme_id')->nullable()->constrained('academic_programmes')->nullOnDelete();
            $table->string('level', 10);
            $table->date('assessment_date');
            $table->unsignedInteger('expected_count')->default(0);
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('time_student_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->nullable()->constrained('time_student_batches')->nullOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_programme_id')->nullable()->constrained('academic_programmes')->nullOnDelete();
            $table->string('level', 10);
            $table->string('sex', 10)->nullable();
            $table->string('response_code', 30)->unique();
            $table->string('started_level', 10)->nullable();
            $table->boolean('still_using_shs1_calculator')->nullable();
            $table->string('calculator_fate', 30)->nullable();
            $table->string('current_calculator_model', 40)->nullable();
            $table->string('wassce_calculator_model', 40)->nullable();
            $table->string('wassce_section', 20)->nullable();

            for ($i = 1; $i <= 25; $i++) {
                $table->unsignedTinyInteger('competency_'.$i)->nullable();
            }

            $table->date('assessment_date');
            $table->string('source', 20)->default('paper_entry');
            $table->string('row_hash', 64)->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('extra')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'row_hash']);
            $table->index(['school_id', 'assessment_date']);
            $table->index(['academic_programme_id', 'level']);
        });

        Schema::create('time_practical_observations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_assessment_id')->nullable()->constrained('time_student_assessments')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->date('observed_on');
            $table->string('observer_name')->nullable();
            $table->string('competency_key', 40);
            $table->unsignedTinyInteger('rating');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_practical_observations');
        Schema::dropIfExists('time_student_assessments');
        Schema::dropIfExists('time_student_batches');
        Schema::dropIfExists('time_teacher_assessments');
    }
};
