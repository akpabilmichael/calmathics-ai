<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_questions', function (Blueprint $table) {
            $table->string('type', 20)->default('question')->after('title');
            $table->string('image_path')->nullable()->after('type');
            $table->index(['type', 'created_at'], 'peer_questions_type_time_index');
        });
    }

    public function down(): void
    {
        Schema::table('peer_questions', function (Blueprint $table) {
            $table->dropIndex('peer_questions_type_time_index');
            $table->dropColumn(['type', 'image_path']);
        });
    }
};
