#!/usr/bin/env bash
set -euo pipefail

# Required: PGHOST, PGPORT, PGDATABASE, PGUSER and a secure libpq credential
# source such as PGPASSFILE. Never put a password in this script or its logs.
: "${PGHOST:?PGHOST is required}"
: "${PGPORT:?PGPORT is required}"
: "${PGDATABASE:?PGDATABASE is required}"
: "${PGUSER:?PGUSER is required}"
: "${BACKUP_DIR:?BACKUP_DIR is required}"

mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR"
timestamp="$(date -u +%Y%m%d_%H%M%S)"
archive="$BACKUP_DIR/luxora_${timestamp}.dump"
metadata="$archive.metadata"

pg_dump --format=custom --file="$archive" --no-password "$PGDATABASE"
sha256sum "$archive" > "$archive.sha256"
{
  printf 'created_at_utc=%s\n' "$(date -u +%Y-%m-%dT%H:%M:%SZ)"
  printf 'database=%s\n' "$PGDATABASE"
  printf 'host=%s\n' "$PGHOST"
  printf 'port=%s\n' "$PGPORT"
  printf 'format=custom\n'
  printf 'archive=%s\n' "$archive"
} > "$metadata"
chmod 600 "$archive" "$archive.sha256" "$metadata"
printf 'Backup created: %s\n' "$archive"
