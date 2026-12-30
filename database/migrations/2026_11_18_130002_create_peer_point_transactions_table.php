<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rule_id')->nullable()->constrained('peer_point_rules')->nullOnDelete();
            $table->integer('points');
            $table->string('reason', 160);
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('awarded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('idempotency_key', 140)->unique();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'peer_points_user_time_index');
            $table->index(['rule_id', 'created_at'], 'peer_points_rule_time_index');
            $table->index(['reference_type', 'reference_id'], 'peer_points_reference_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_point_transactions');
    }
};
