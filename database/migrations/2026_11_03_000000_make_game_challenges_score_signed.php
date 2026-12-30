<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Calculator Race can score below zero when a round times out,
     * so the challenge score must accept negative values.
     */
    public function up(): void
    {
        Schema::table('game_challenges', function (Blueprint $table) {
            $table->integer('score')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('game_challenges', function (Blueprint $table) {
            $table->unsignedTinyInteger('score')->default(0)->change();
        });
    }
};
