<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_guardian_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peer_profile_id')->constrained('peer_profiles')->cascadeOnDelete();
            $table->text('guardian_name');
            $table->string('relationship', 50);
            $table->text('guardian_contact');
            $table->string('consent_version', 40);
            $table->timestamp('consented_at');
            $table->string('verification_method', 30)->default('self_declared');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['peer_profile_id', 'revoked_at'], 'peer_consents_profile_active_index');
            $table->index(['user_id', 'revoked_at'], 'peer_consents_user_active_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_guardian_consents');
    }
};
