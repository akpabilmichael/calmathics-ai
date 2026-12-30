<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('game_challenges', function (Blueprint $table) {
            $table->string('subject')->nullable()->after('game_name');
            $table->string('class_level')->nullable()->after('subject');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_challenges', function (Blueprint $table) {
            $table->dropColumn([
                'subject',
                'class_level',
            ]);
        });
    }
};