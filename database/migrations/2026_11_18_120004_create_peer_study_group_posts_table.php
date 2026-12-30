<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_study_group_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peer_study_group_id')->constrained('peer_study_groups', 'id', 'peer_group_post_group_fk')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->string('type', 20)->default('discussion');
            $table->boolean('is_pinned')->default(false);
            $table->string('status', 20)->default('visible');
            $table->unsignedSmallInteger('report_count')->default(0);
            $table->timestamps();

            $table->index(['peer_study_group_id', 'status', 'created_at'], 'peer_group_posts_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_study_group_posts');
    }
};
