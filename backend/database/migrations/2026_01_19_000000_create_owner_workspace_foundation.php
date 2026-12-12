<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table): void {
            $table->string('organization_code')->nullable()->unique();
            $table->string('legal_business_name')->nullable();
            $table->string('business_registration_reference')->nullable();
            $table->string('tax_registration_reference')->nullable();
            $table->string('website')->nullable();
            $table->string('default_language', 10)->default('en');
            $table->text('business_description')->nullable();
            $table->string('logo_media_id')->nullable();
            $table->json('business_address')->nullable();
        });
        Schema::table('legal_entities', function (Blueprint $table): void {
            $table->string('registration_reference')->nullable();
            $table->string('tax_registration')->nullable();
            $table->string('country_code', 2)->nullable();
            $table->json('registered_address')->nullable();
            $table->string('fiscal_year_start', 5)->default('01-01');
            $table->json('accounting_configuration')->nullable();
        });
        Schema::table('hotels', function (Blueprint $table): void {
            $table->foreignUuid('legal_entity_id')->nullable()->constrained('legal_entities')->nullOnDelete();
            $table->string('hotel_code')->nullable();
        });
        Schema::create('organization_settings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete();
            $table->string('setting_key');
            $table->json('setting_value')->nullable();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['organization_id', 'setting_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_settings');
        Schema::table('hotels', function (Blueprint $table): void { $table->dropForeign(['legal_entity_id']); $table->dropColumn(['legal_entity_id', 'hotel_code']); });
        Schema::table('legal_entities', function (Blueprint $table): void { $table->dropColumn(['registration_reference', 'tax_registration', 'country_code', 'registered_address', 'fiscal_year_start', 'accounting_configuration']); });
        Schema::table('organizations', function (Blueprint $table): void { $table->dropUnique(['organization_code']); $table->dropColumn(['organization_code', 'legal_business_name', 'business_registration_reference', 'tax_registration_reference', 'website', 'default_language', 'business_description', 'logo_media_id', 'business_address']); });
    }
};
