<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('legal_entities', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->string('name');
            $table->string('functional_currency', 3);
            $table->string('status')->default('draft')->index();
            $table->timestamps();
            $table->unique(['organization_id', 'code']);
        });

        Schema::create('accounting_books', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('legal_entity_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->string('name');
            $table->string('book_type')->default('accrual');
            $table->string('status')->default('open')->index();
            $table->timestamps();
            $table->unique(['legal_entity_id', 'code']);
        });

        Schema::create('fiscal_years', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('accounting_book_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status')->default('open')->index();
            $table->timestamps();
            $table->unique(['accounting_book_id', 'year']);
        });

        Schema::create('accounting_periods', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('fiscal_year_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('period_number');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status')->default('open')->index();
            $table->timestamp('closed_at')->nullable();
            $table->foreignUuid('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['fiscal_year_id', 'period_number']);
        });

        Schema::create('chart_accounts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('accounting_book_id')->constrained()->cascadeOnDelete();
            $table->uuid('parent_id')->nullable();
            $table->string('account_code');
            $table->string('account_name');
            $table->string('account_type');
            $table->string('normal_balance');
            $table->boolean('posting_allowed')->default(true);
            $table->boolean('reconciliation_required')->default(false);
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->unique(['accounting_book_id', 'account_code']);
        });

        Schema::table('chart_accounts', function (Blueprint $table): void {
            $table->foreign('parent_id', 'chart_accounts_parent_id_foreign')->references('id')->on('chart_accounts')->restrictOnDelete();
        });

        Schema::create('journal_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('accounting_book_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('accounting_period_id')->constrained()->restrictOnDelete();
            $table->string('entry_number');
            $table->date('entry_date');
            $table->string('currency', 3);
            $table->string('source_type')->nullable();
            $table->uuid('source_id')->nullable();
            $table->string('description');
            $table->string('status')->default('posted')->index();
            $table->foreignUuid('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
            $table->unique(['accounting_book_id', 'entry_number']);
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('journal_lines', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('journal_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('chart_account_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('line_number');
            $table->unsignedBigInteger('debit_minor')->default(0);
            $table->unsignedBigInteger('credit_minor')->default(0);
            $table->string('description')->nullable();
            $table->foreignUuid('hotel_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('department_id')->nullable();
            $table->foreignUuid('cost_center_id')->nullable();
            $table->timestamps();
            $table->unique(['journal_entry_id', 'line_number']);
            $table->index(['chart_account_id', 'created_at']);
        });
    }

    public function down(): void
    {
        foreach (['journal_lines', 'journal_entries', 'chart_accounts', 'accounting_periods', 'fiscal_years', 'accounting_books', 'legal_entities'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
