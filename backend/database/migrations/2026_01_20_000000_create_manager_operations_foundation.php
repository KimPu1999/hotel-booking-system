<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hotel_operational_days', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('hotel_id')->unique()->constrained()->cascadeOnDelete();
            $table->date('business_date');
            $table->date('last_closed_date')->nullable();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        Schema::table('rooms', function (Blueprint $table): void {
            $table->string('occupancy_status')->default('vacant')->index();
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table): void { $table->dropColumn('occupancy_status'); });
        Schema::dropIfExists('hotel_operational_days');
    }
};
