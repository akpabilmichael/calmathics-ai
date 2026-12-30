<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_answer_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_answer_id')->constrained('peer_answers', 'id', 'peer_answer_vote_answer_fk')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['peer_answer_id', 'user_id'], 'peer_answer_vote_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_answer_votes');
    }
};
