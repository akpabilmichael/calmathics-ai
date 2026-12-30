<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_profiles', function (Blueprint $table) {
            $table->index('points_balance', 'peer_profiles_points_index');
            $table->index('sessions_completed', 'peer_profiles_sessions_index');
        });
    }

    public function down(): void
    {
        Schema::table('peer_profiles', function (Blueprint $table) {
            $table->dropIndex('peer_profiles_points_index');
            $table->dropIndex('peer_profiles_sessions_index');
        });
    }
};
