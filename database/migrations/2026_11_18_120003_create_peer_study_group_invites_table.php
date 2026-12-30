<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_study_group_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_study_group_id')->constrained('peer_study_groups', 'id', 'peer_group_invite_group_fk')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->timestamp('expires_at')->nullable();
            $table->unsignedSmallInteger('max_uses')->default(1);
            $table->unsignedSmallInteger('uses_count')->default(0);
            $table->timestamps();

            $table->index(['peer_study_group_id', 'expires_at'], 'peer_group_invite_group_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_study_group_invites');
    }
};
