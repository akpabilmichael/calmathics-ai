<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            $table->string('sms_message_id')->nullable()->after('phone')->index();
            $table->string('sms_status', 30)->nullable()->after('sms_message_id');
            $table->timestamp('sms_delivered_at')->nullable()->after('sms_status');
        });
    }

    public function down(): void
    {
        Schema::table('otp_verifications', function (Blueprint $table) {
            $table->dropColumn(['sms_message_id', 'sms_status', 'sms_delivered_at']);
        });
    }
};
