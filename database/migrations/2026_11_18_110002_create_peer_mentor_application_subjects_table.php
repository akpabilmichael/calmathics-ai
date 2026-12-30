<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_mentor_application_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_mentor_application_id')
                ->constrained('peer_mentor_applications', 'id', 'peer_app_subject_app_fk')
                ->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')
                ->constrained('curriculum_subjects', 'id', 'peer_app_subject_curriculum_fk')
                ->cascadeOnDelete();
            $table->string('status', 30)->default('requested');
            $table->string('method', 30)->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assessed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(
                ['peer_mentor_application_id', 'curriculum_subject_id'],
                'peer_mentor_app_subject_unique'
            );
            $table->index(['status', 'created_at'], 'peer_mentor_app_subject_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_mentor_application_subjects');
    }
};
