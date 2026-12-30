<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_session_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_mentoring_session_id')->constrained('peer_mentoring_sessions', 'id', 'peer_session_resource_session_fk')->cascadeOnDelete();
            $table->foreignId('peer_resource_id')->constrained('peer_resources', 'id', 'peer_session_resource_resource_fk')->cascadeOnDelete();
            $table->foreignId('added_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['peer_mentoring_session_id', 'peer_resource_id'], 'peer_session_resource_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_session_resources');
    }
};
