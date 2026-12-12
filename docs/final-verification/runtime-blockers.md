# Runtime Blockers

- PostgreSQL configured on `127.0.0.1:5433` could not be reached; `php artisan migrate:status` failed with `Operation not permitted`.
- Redis configured on `127.0.0.1:6379` could not be reached; `php artisan optimize:clear` failed through Predis.
- Nothing was listening on Laravel HTTP port `127.0.0.1:8000` or WebSocket port `127.0.0.1:8080`.
- npm security audit could not reach `registry.npmjs.org` (`ENOTFOUND`), so it is neither a pass nor a vulnerability result.
- Flutter is unavailable.

No destructive migration, `migrate:fresh`, or `db:wipe` command was executed.
