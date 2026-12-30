<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_learning_needs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_profile_id')->constrained('peer_profiles')->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->string('topic')->nullable();
            $table->string('priority', 20)->default('medium');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(
                ['peer_profile_id', 'curriculum_subject_id'],
                'peer_need_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_learning_needs');
    }
};
