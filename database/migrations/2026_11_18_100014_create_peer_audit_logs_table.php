<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->text('description');
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['action', 'created_at'], 'peer_audit_action_index');
            $table->index(['auditable_type', 'auditable_id'], 'peer_audit_auditable_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_audit_logs');
    }
};
