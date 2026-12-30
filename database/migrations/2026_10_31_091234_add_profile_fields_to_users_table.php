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
        Schema::table('users', function (Blueprint $table) {
            $table->integer('games_played')->default(0)->after('school_name');
            $table->integer('games_won')->default(0)->after('games_played');
            $table->integer('games_lost')->default(0)->after('games_won');
            $table->integer('challenges_sent')->default(0)->after('games_lost');
            $table->integer('challenges_received')->default(0)->after('challenges_sent');
            $table->integer('challenges_won')->default(0)->after('challenges_received');
            $table->integer('challenges_lost')->default(0)->after('challenges_won');
            $table->integer('best_score')->default(0)->after('challenges_lost');
            $table->json('weak_areas')->nullable()->after('best_score');
            $table->json('strengths')->nullable()->after('weak_areas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'games_played',
                'games_won',
                'games_lost',
                'challenges_sent',
                'challenges_received',
                'challenges_won',
                'challenges_lost',
                'best_score',
                'weak_areas',
                'strengths',
            ]);
        });
    }
};
