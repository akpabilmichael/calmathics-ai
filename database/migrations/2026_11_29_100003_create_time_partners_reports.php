<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo_path');
            $table->string('website_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('time_reports', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->boolean('include_teachers')->default(true);
            $table->boolean('include_students')->default(true);
            $table->json('partner_ids')->nullable();
            $table->string('status', 20)->default('draft');
            $table->json('data_snapshot')->nullable();
            $table->json('ai_sections')->nullable();
            $table->string('ai_status', 20)->default('not_generated');
            $table->string('ai_model')->nullable();
            $table->timestamp('ai_generated_at')->nullable();
            $table->foreignId('ai_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('finalised_at')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('docx_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index(['school_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_reports');
        Schema::dropIfExists('time_partners');
    }
};
