<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_session_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('peer_mentoring_sessions')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->string('type', 20)->default('text');
            $table->string('moderated_status', 20)->default('visible');
            $table->foreignId('hidden_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('hidden_at')->nullable();
            $table->unsignedSmallInteger('report_count')->default(0);
            $table->timestamps();

            $table->index(['session_id', 'created_at'], 'peer_session_messages_session_index');
            $table->index(['moderated_status', 'created_at'], 'peer_session_messages_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_session_messages');
    }
};
