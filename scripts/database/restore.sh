#!/usr/bin/env bash
set -euo pipefail

# This restores into an existing isolated database. It never creates or drops
# a database and rejects production-like target names by default.
: "${BACKUP_FILE:?BACKUP_FILE is required}"
: "${RESTORE_DATABASE:?RESTORE_DATABASE is required}"
: "${PGHOST:?PGHOST is required}"
: "${PGPORT:?PGPORT is required}"
: "${PGUSER:?PGUSER is required}"

case "$RESTORE_DATABASE" in
  *prod*|*production*|*live*) echo 'Refusing production-like restore target.' >&2; exit 2;;
esac
[[ -f "$BACKUP_FILE" ]] || { echo 'Backup file not found.' >&2; exit 1; }
[[ -f "$BACKUP_FILE.sha256" ]] || { echo 'Checksum file not found.' >&2; exit 1; }
if command -v sha256sum >/dev/null 2>&1; then
  sha256sum --check "$BACKUP_FILE.sha256"
else
  shasum -a 256 --check "$BACKUP_FILE.sha256"
fi
pg_restore --exit-on-error --no-owner --no-privileges --dbname="$RESTORE_DATABASE" "$BACKUP_FILE"
printf 'Restore completed into isolated target: %s\n' "$RESTORE_DATABASE"
