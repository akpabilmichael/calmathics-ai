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
            $table->string('phone')->unique()->nullable()->after('email');
            $table->string('country_code', 10)->nullable()->after('phone');
            $table->string('dial_code', 10)->nullable()->after('country_code');
            $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
            $table->string('registration_source', 20)->default('direct')->after('phone_verified_at');
            $table->timestamp('last_login_at')->nullable()->after('registration_source');
            $table->timestamp('last_activity_at')->nullable()->after('last_login_at');
            $table->string('school_name')->nullable()->after('name');
            $table->string('email')->nullable()->change();
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'country_code',
                'dial_code',
                'phone_verified_at',
                'registration_source',
                'last_login_at',
                'last_activity_at',
            ]);
            $table->string('email')->nullable(false)->change();
            $table->string('password')->nullable(false)->change();
        });
    }
};
