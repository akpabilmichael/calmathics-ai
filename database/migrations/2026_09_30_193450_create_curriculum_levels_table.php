<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_levels', function (Blueprint $table) {
            $table->id();

            $table->foreignId('curriculum_subject_id')
                ->constrained('curriculum_subjects')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('slug');

            $table->timestamps();

            $table->unique([
                'curriculum_subject_id',
                'slug'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_levels');
    }
};