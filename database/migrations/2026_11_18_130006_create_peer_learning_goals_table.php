<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_learning_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->nullable()->constrained('curriculum_subjects')->nullOnDelete();
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->string('target_type', 30)->default('custom');
            $table->unsignedInteger('target_value')->default(1);
            $table->unsignedInteger('current_value')->default(0);
            $table->string('status', 20)->default('active');
            $table->date('due_date')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status'], 'peer_goals_user_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_learning_goals');
    }
};
