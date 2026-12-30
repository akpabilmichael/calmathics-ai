<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_study_group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_study_group_id')->constrained('peer_study_groups', 'id', 'peer_group_member_group_fk')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('member');
            $table->string('status', 20)->default('active');
            $table->timestamp('joined_at')->nullable();
            $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['peer_study_group_id', 'user_id'], 'peer_group_member_unique');
            $table->index(['user_id', 'status'], 'peer_group_member_user_index');
            $table->index(['peer_study_group_id', 'role'], 'peer_group_member_role_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_study_group_members');
    }
};
