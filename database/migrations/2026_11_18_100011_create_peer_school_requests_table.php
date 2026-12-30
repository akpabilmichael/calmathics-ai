<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_school_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peer_profile_id')->nullable()->constrained('peer_profiles')->nullOnDelete();
            $table->string('proposed_name');
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('district')->nullable();
            $table->string('evidence_path')->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->foreignId('created_school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at'], 'peer_school_requests_status_index');
            $table->index(['user_id', 'status'], 'peer_school_requests_user_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_school_requests');
    }
};
