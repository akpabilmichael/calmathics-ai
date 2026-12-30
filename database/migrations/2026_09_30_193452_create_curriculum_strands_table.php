<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_strands', function (Blueprint $table) {
            $table->id();

            $table->foreignId('curriculum_level_id')
                ->constrained('curriculum_levels')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('slug');
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique([
                'curriculum_level_id',
                'slug'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_strands');
    }
};