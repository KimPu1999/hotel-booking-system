# PostgreSQL Migration Repair Report

Date: 2026-12-12

## Root-cause finding

The reported failure is in `backend/database/migrations/2026_01_03_000000_create_discovery_content_foundation.php`, on the `destinations_parent_id_foreign` self-reference. The original migration declared `parent_id` with `foreignUuid(...)->constrained('destinations')` inside the same table-creation callback. Although the source also declares `destinations.id` as a UUID primary key, PostgreSQL reported that no eligible unique key was visible for the referenced column during the failed migration.

The migration was repaired so table creation and self-reference are separate schema operations:

1. Create `destinations.id` as a single-column UUID primary key.
2. Create nullable UUID `parent_id` with the same type.
3. Add the named `destinations_parent_id_foreign` constraint after the table exists, referencing `destinations.id` with `ON DELETE SET NULL`.

This preserves the hierarchy and does not add a second primary key, weaken constraints, or delete data.

## Data/schema verification status

The configured connection is PostgreSQL at `127.0.0.1:5433`, database `luxora`, user `luxora` (password not recorded). The database is not reachable in this environment: `pg_isready` reports no response and `php artisan migrate:status` fails with SQLSTATE `08006` / `Operation not permitted`. Therefore duplicate IDs, orphan parents, cross-tenant references, cycles, existing constraints, and applied migration history could not be inspected and no database mutation was attempted.

The repository source confirms all UUID primary keys in the foundation migrations use `$table->uuid('id')->primary()`. The destination migration now uses matching UUID types for `id` and `parent_id` and a deterministic FK name.

## Safety

- No `migrate:fresh`, `db:wipe`, `DROP DATABASE`, or `DROP SCHEMA` command was executed.
- No users, reservations, financial records, or existing password hashes were modified.
- No corrective migration was run because the target database is unavailable and its actual state is unknown.
- If the original migration has already been applied in another environment, inspect its live constraint/catalog state first; use a separately reviewed additive corrective migration rather than replaying or editing deployed history.

## Verification results

- PHP lint: PASS for application, route, migration, and test PHP files.
- PHPUnit: PASS — 3 tests, 13 assertions; 2 existing PHP deprecations.
- `composer validate --no-check-publish`: PASS.
- `php artisan --version`: PASS — Laravel 11.44.7.
- `php artisan route:list`: PASS.
- `php artisan migrate:status`: BLOCKED by PostgreSQL connectivity.
- Fresh isolated PostgreSQL migration: NOT RUN; no isolated database was provisioned.
- Existing database upgrade: BLOCKED; database unavailable.
- Authentication/browser verification: BLOCKED by the same runtime dependency failure.

## Remaining blockers

Provision or start the intended PostgreSQL instance, verify credentials and existing schema, take an approved backup, run `migrate:status`, inspect pending SQL, and then run the repaired migration safely. Afterward verify destination creation, parent assignment, `ON DELETE SET NULL`, duplicate/invalid FK rejection, tenant isolation, and the original authentication flow.
