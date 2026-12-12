<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservation_rooms', function (Blueprint $table): void {
            $table->unsignedSmallInteger('room_quantity')->default(1)->after('room_type_id');
        });
    }

    public function down(): void
    {
        Schema::table('reservation_rooms', function (Blueprint $table): void {
            $table->dropColumn('room_quantity');
        });
    }
};
