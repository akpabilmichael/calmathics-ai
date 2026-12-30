<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_questions', function (Blueprint $table) {
            $table->foreignId('curriculum_content_id')
                ->nullable()
                ->after('class_level')
                ->constrained('curriculum_contents')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('game_questions', function (Blueprint $table) {
            $table->dropForeign(['curriculum_content_id']);
            $table->dropColumn('curriculum_content_id');
        });
    }
};