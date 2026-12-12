# Accounting Ledger Migration Repair Report

Date: 2026-12-12

## Root cause

`2026_01_15_000000_create_accounting_ledger_foundation.php` declared `chart_accounts.parent_id` with an inline self-referencing `constrained('chart_accounts')` FK. PostgreSQL failed with SQLSTATE `42830` while adding `chart_accounts_parent_id_foreign`. The repair keeps `chart_accounts.id` as a UUID primary key and creates nullable UUID `parent_id` first, then adds the named `ON DELETE RESTRICT` FK after the table and primary key exist.

This is the same safe pattern used for the repaired destinations hierarchy. It does not add a second primary key, remove constraints, change accounting columns, or modify financial records.

## Accounting dependency order

`organizations → legal_entities → accounting_books → fiscal_years → accounting_periods → chart_accounts → journal_entries → journal_lines`.

The migration creates these tables in that order. The chart-account self-reference is now created after `chart_accounts` exists. `journal_lines.chart_account_id` references the UUID primary key. `department_id` and `cost_center_id` are currently UUID columns without FK declarations in the actual migration; no missing table was invented.

## Verification

- Accounting migration PHP lint: PASS.
- `git diff --check`: PASS.
- PHPUnit baseline: PASS — 3 tests, 13 assertions; 2 existing deprecations.
- Live `migrate:status`, `migrate --pretend`, and `migrate`: require the user's reachable PostgreSQL runtime and were not fabricated here.
- Existing financial rows/constraints: not modified or inspected without a live database backup/catalog access.

## Safe execution

After backing up the existing database and confirming the migration is still pending, run `php artisan migrate` from `backend/`. Do not run `migrate:fresh`, `migrate:reset`, `db:wipe`, or destructive SQL. Then verify chart-account root/child creation, parent deletion restriction, tenant/ledger isolation, and balanced journal posting.
