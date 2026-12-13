# Backup and restore

A PostgreSQL custom-format backup was created at artifacts/environment-recovery/backups/luxora_20261213_023708.dump using the PostgreSQL 18.7 Postgres.app client. The archive TOC was readable and its SHA-256 checksum verified. The first attempt with Homebrew pg_dump 16 failed safely due server/client version mismatch and produced no usable archive. Restore was not executed because no empty isolated restore database was created; existing luxora_test was preserved.
