<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_school_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_profile_id')->constrained('peer_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->string('method', 30)->default('document');
            $table->string('evidence_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at'], 'peer_school_verifications_status_index');
            $table->index(['peer_profile_id', 'status'], 'peer_school_verifications_profile_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_school_verifications');
    }
};
