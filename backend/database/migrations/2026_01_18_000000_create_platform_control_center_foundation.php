<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table): void {
            $table->string('status')->default('draft')->index();
            $table->string('business_type')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('country_code', 2)->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->string('suspension_reason')->nullable();
        });
        Schema::table('hotels', function (Blueprint $table): void {
            $table->string('property_type')->nullable();
            $table->string('operational_status')->default('draft')->index();
            $table->string('booking_status')->default('closed')->index();
            $table->string('approval_status')->default('pending')->index();
            $table->timestamp('approved_at')->nullable();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('approval_comment')->nullable();
        });
        Schema::create('organization_status_history', function (Blueprint $table): void {
            $table->uuid('id')->primary(); $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete(); $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete(); $table->string('from_status')->nullable(); $table->string('to_status'); $table->text('reason')->nullable(); $table->timestamps();
        });
        Schema::create('hotel_publication_history', function (Blueprint $table): void {
            $table->uuid('id')->primary(); $table->foreignUuid('hotel_id')->constrained()->cascadeOnDelete(); $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete(); $table->string('action'); $table->text('comment')->nullable(); $table->timestamps();
        });
        Schema::create('subscription_plans', function (Blueprint $table): void {
            $table->uuid('id')->primary(); $table->string('code')->unique(); $table->string('name'); $table->text('description')->nullable(); $table->string('status')->default('draft')->index(); $table->timestamps();
        });
        Schema::create('subscription_plan_versions', function (Blueprint $table): void {
            $table->uuid('id')->primary(); $table->foreignUuid('subscription_plan_id')->constrained()->cascadeOnDelete(); $table->unsignedInteger('version'); $table->string('billing_interval'); $table->string('currency', 3); $table->unsignedBigInteger('price_minor'); $table->unsignedSmallInteger('trial_days')->default(0); $table->json('limits')->nullable(); $table->json('entitlements')->nullable(); $table->date('effective_from')->nullable(); $table->date('effective_to')->nullable(); $table->string('status')->default('draft'); $table->timestamps(); $table->unique(['subscription_plan_id', 'version']);
        });
        Schema::create('subscriptions', function (Blueprint $table): void {
            $table->uuid('id')->primary(); $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete(); $table->foreignUuid('subscription_plan_version_id')->constrained()->restrictOnDelete(); $table->string('status')->default('trialing')->index(); $table->date('starts_at'); $table->date('current_period_start'); $table->date('current_period_end'); $table->date('next_billing_at')->nullable(); $table->timestamps(); $table->index(['organization_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions'); Schema::dropIfExists('subscription_plan_versions'); Schema::dropIfExists('subscription_plans'); Schema::dropIfExists('hotel_publication_history'); Schema::dropIfExists('organization_status_history');
        Schema::table('hotels', function (Blueprint $table): void { $table->dropForeign(['approved_by']); $table->dropColumn(['property_type', 'operational_status', 'booking_status', 'approval_status', 'approved_at', 'approved_by', 'approval_comment']); });
        Schema::table('organizations', function (Blueprint $table): void { $table->dropColumn(['status', 'business_type', 'contact_email', 'contact_phone', 'country_code', 'activated_at', 'suspended_at', 'suspension_reason']); });
    }
};
