# Local Development Setup

Use the repository root for `make` commands. The Laravel application itself lives in `backend/`.

```bash
make doctor
make status
make migrate
make backend
make admin
```

Run `php artisan luxora:env-check` from `backend/` before login testing. Start PostgreSQL on `127.0.0.1:5433` and Redis on `127.0.0.1:6379`; do not run destructive migration commands against business data.
