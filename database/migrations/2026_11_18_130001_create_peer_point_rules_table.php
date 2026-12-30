<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_point_rules', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('label', 120);
            $table->text('description')->nullable();
            $table->integer('points')->default(0);
            $table->unsignedSmallInteger('daily_cap')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('conditions')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'key'], 'peer_point_rules_active_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_point_rules');
    }
};
