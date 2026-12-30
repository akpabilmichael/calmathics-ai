<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('commentable_type');
            $table->unsignedBigInteger('commentable_id');
            $table->text('body');
            $table->string('status', 20)->default('visible');
            $table->unsignedSmallInteger('report_count')->default(0);
            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id', 'created_at'], 'peer_comments_morph_index');
            $table->index(['user_id', 'created_at'], 'peer_comments_user_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_comments');
    }
};
