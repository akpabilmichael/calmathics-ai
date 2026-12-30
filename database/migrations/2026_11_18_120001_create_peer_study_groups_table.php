<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_study_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('curriculum_subject_id')->constrained('curriculum_subjects')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('objectives')->nullable();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('visibility', 20)->default('public');
            $table->string('status', 20)->default('active');
            $table->unsignedSmallInteger('max_members')->default(30);
            $table->string('meeting_schedule', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['curriculum_subject_id', 'status'], 'peer_groups_subject_status_index');
            $table->index(['visibility', 'status'], 'peer_groups_visibility_status_index');
            $table->index(['owner_id', 'status'], 'peer_groups_owner_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_study_groups');
    }
};
