<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('curriculum_subject_id')->nullable()->constrained('curriculum_subjects')->nullOnDelete();
            $table->foreignId('curriculum_content_id')->nullable()->constrained('curriculum_contents')->nullOnDelete();
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->string('type', 20)->default('link');
            $table->string('url', 500)->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_approved', 'is_active'], 'peer_resources_visibility_index');
            $table->index(['curriculum_subject_id', 'is_active'], 'peer_resources_subject_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_resources');
    }
};
