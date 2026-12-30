<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('district')->nullable();
            $table->string('ownership', 30)->nullable();
            $table->string('gender', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['name', 'region_id'], 'schools_name_region_unique');
            $table->index(['region_id', 'is_active'], 'schools_region_active_index');
            $table->index(['is_active', 'is_verified'], 'schools_active_verified_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
