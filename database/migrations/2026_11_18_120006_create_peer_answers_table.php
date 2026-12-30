<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_question_id')->constrained('peer_questions', 'id', 'peer_answer_question_fk')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_accepted')->default(false);
            $table->unsignedSmallInteger('helpful_count')->default(0);
            $table->string('status', 20)->default('visible');
            $table->timestamps();

            $table->index(['peer_question_id', 'status', 'created_at'], 'peer_answers_question_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_answers');
    }
};
