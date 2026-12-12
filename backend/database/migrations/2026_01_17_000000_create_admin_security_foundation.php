<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('password_changed_at')->nullable();
            $table->timestamp('mfa_enabled_at')->nullable();
            $table->text('mfa_secret')->nullable();
            $table->json('mfa_recovery_code_hashes')->nullable();
            $table->unsignedSmallInteger('mfa_failed_attempts')->default(0);
            $table->timestamp('mfa_locked_until')->nullable();
            $table->unsignedBigInteger('mfa_last_totp_step')->nullable();
            $table->string('suspension_reason')->nullable();
        });

        Schema::create('admin_invitations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('email')->index();
            $table->string('name')->nullable();
            $table->foreignUuid('role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('hotel_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('invited_by')->constrained('users')->cascadeOnDelete();
            $table->string('token_hash', 128)->unique();
            $table->string('status')->default('pending')->index();
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->index(['email', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_invitations');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['activated_at', 'password_changed_at', 'mfa_enabled_at', 'mfa_secret', 'mfa_recovery_code_hashes', 'mfa_failed_attempts', 'mfa_locked_until', 'mfa_last_totp_step', 'suspension_reason']);
        });
    }
};
