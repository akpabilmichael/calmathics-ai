<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_badge_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('badge_id')->constrained('peer_badges')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('awarded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('evidence')->nullable();
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->unique(['badge_id', 'user_id'], 'peer_badge_award_unique');
            $table->index(['user_id', 'awarded_at'], 'peer_badge_award_user_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_badge_awards');
    }
};
