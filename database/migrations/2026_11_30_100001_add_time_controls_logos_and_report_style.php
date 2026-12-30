<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('time_school_profiles', function (Blueprint $table) {
            $table->boolean('pre_assessment_open')->default(false)->after('status');
            $table->boolean('post_assessment_open')->default(false)->after('pre_assessment_open');
            $table->string('logo_path')->nullable()->after('notes');
        });

        Schema::table('time_teacher_participants', function (Blueprint $table) {
            $table->string('recovery_ip_hash', 64)->nullable()->index()->after('label');
        });

        Schema::table('time_reports', function (Blueprint $table) {
            $table->string('report_style', 20)->default('technical')->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('time_reports', function (Blueprint $table) {
            $table->dropColumn('report_style');
        });

        Schema::table('time_teacher_participants', function (Blueprint $table) {
            $table->dropColumn('recovery_ip_hash');
        });

        Schema::table('time_school_profiles', function (Blueprint $table) {
            $table->dropColumn(['pre_assessment_open', 'post_assessment_open', 'logo_path']);
        });
    }
};
