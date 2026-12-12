# LUXORA database disaster recovery runbook

## Current status

This is a runbook and tooling foundation, not evidence of an operational backup or restore. The workspace has no verified PostgreSQL connection, Laravel bootstrap, backup archive, WAL destination, replica, or completed restore drill.

Planning targets are RPO 15 minutes and RTO 60 minutes. They are not guarantees until measured with the actual database size, backup storage, WAL lag, restore throughput, and provider dependencies.

## Backup

Set `PGHOST`, `PGPORT`, `PGDATABASE`, `PGUSER`, `PGPASSFILE`, and a protected `BACKUP_DIR`, then run `scripts/database/backup.sh`. The script uses a custom `pg_dump` archive, writes a SHA-256 checksum and metadata, avoids passwords in arguments, and sets restrictive permissions. Retention and encrypted off-site replication must be supplied by infrastructure.

## Restore

Use a pre-created isolated database such as `luxora_restore_test`:

```sh
BACKUP_FILE=/secure/backups/luxora_YYYYMMDD_HHMMSS.dump \
RESTORE_DATABASE=luxora_restore_test \
PGHOST=127.0.0.1 PGPORT=5433 PGUSER=luxora \
bash scripts/database/restore.sh
```

The guard rejects production-like target names, verifies the checksum, and does not drop or create databases. After restore, verify extensions, tables, foreign keys, unique indexes, representative row counts, inventory counters, payment/refund totals, and loyalty balances before allowing application traffic.

## Incidents

For server/storage failure: suspend writes, declare the incident, select the newest verified archive, restore to isolation, validate financial and inventory reconciliations, then promote only after application connectivity and duplicate-payment safeguards are confirmed.

For accidental deletion or corruption: preserve the source system, capture timestamps and logs, use PITR only if WAL archiving is verified, and reconcile before copying any repaired records back.

For credential compromise: revoke credentials, rotate roles and backup keys, preserve audit evidence, and treat all payment/webhook credentials as exposed until verified.

Redis outage must not cause duplicate booking/payment processing; queue consumers need idempotency keys and replay-safe handlers. No PITR, replica, or recovery drill is currently verified.
