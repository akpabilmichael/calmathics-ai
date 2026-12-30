<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_answers', function (Blueprint $table) {
            $table->unsignedSmallInteger('disagree_count')->default(0)->after('helpful_count');
        });

        Schema::table('peer_answer_votes', function (Blueprint $table) {
            $table->tinyInteger('value')->default(1)->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('peer_answer_votes', function (Blueprint $table) {
            $table->dropColumn('value');
        });

        Schema::table('peer_answers', function (Blueprint $table) {
            $table->dropColumn('disagree_count');
        });
    }
};
