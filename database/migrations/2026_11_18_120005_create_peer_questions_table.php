<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->foreignId('curriculum_content_id')->nullable()->constrained('curriculum_contents')->nullOnDelete();
            $table->string('title', 180);
            $table->text('body');
            $table->string('status', 20)->default('open');
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('answers_count')->default(0);
            $table->boolean('is_flagged')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['curriculum_subject_id', 'status', 'created_at'], 'peer_questions_subject_status_index');
            $table->index(['user_id', 'created_at'], 'peer_questions_user_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_questions');
    }
};
