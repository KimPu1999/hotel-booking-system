# Database Integrity Report

Static source checks and PHP lint pass. Runtime integrity checks are BLOCKED by PostgreSQL connectivity (`SQLSTATE[08006]`, `Operation not permitted`). Duplicate IDs, null IDs, orphan parents, cross-tenant references, cycles, and live foreign-key catalogs were not guessed or altered.

Required follow-up on a reachable, backed-up database: inspect `pg_constraint`, `pg_index`, `pg_attribute`, migration history, and affected rows; then run reviewed pending migrations. Never use `migrate:fresh`, `db:wipe`, or destructive schema commands against business data.
