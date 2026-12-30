<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_mentor_applications', function (Blueprint $table) {
            $table->text('motivation')->nullable()->change();
            $table->text('academic_strengths')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('peer_mentor_applications', function (Blueprint $table) {
            $table->text('motivation')->nullable(false)->change();
            $table->text('academic_strengths')->nullable(false)->change();
        });
    }
};
