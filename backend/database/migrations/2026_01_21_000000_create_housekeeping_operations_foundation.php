<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('housekeeping_tasks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('hotel_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('room_id')->nullable()->constrained()->nullOnDelete();
            $table->string('task_reference')->unique();
            $table->string('task_type');
            $table->string('source_type')->nullable();
            $table->uuid('source_id')->nullable();
            $table->string('priority')->default('normal')->index();
            $table->string('status')->default('pending')->index();
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('scheduled_date');
            $table->timestamp('due_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->json('checklist')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['hotel_id', 'scheduled_date', 'status']);
            $table->index(['source_type', 'source_id']);
        });
        Schema::create('housekeeping_task_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('housekeeping_task_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->string('reason')->nullable();
            $table->unsignedInteger('task_version');
            $table->timestamps();
        });
        Schema::create('room_inspections', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('hotel_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('room_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('housekeeping_task_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('inspector_id')->constrained('users')->restrictOnDelete();
            $table->string('result')->index();
            $table->json('checklist')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_inspections');
        Schema::dropIfExists('housekeeping_task_events');
        Schema::dropIfExists('housekeeping_tasks');
    }
};
