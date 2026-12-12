# Environment Variable Reference

Private `.env` files are ignored. Never commit values for `APP_KEY`, `DB_PASSWORD`, `REDIS_PASSWORD`, mail, payment, storage, or push providers.

| Variable | Local purpose | Required |
|---|---|---|
| `APP_KEY` | Laravel encryption/cookies | Yes |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | PostgreSQL | Yes |
| `CACHE_STORE`, `QUEUE_CONNECTION` | Cache and jobs | Yes for configured runtime |
| `REDIS_HOST`, `REDIS_PORT`, `REDIS_PASSWORD` | Redis | Yes when Redis drivers are selected |
| `SESSION_DRIVER`, `SESSION_DOMAIN`, `SESSION_SECURE_COOKIE` | Admin session cookies | Yes |
| `SANCTUM_STATEFUL_DOMAINS` | Credentialed SPA origins | Yes |
| `CORS_ALLOWED_ORIGINS` | Exact browser origins | Yes for SPA requests |
| `ADMIN_URL` | Admin origin | Yes for local integration |
| `VITE_API_BASE_URL`, `VITE_BACKEND_URL` | Browser API origins | Admin only |

Current local hostname policy allows `localhost:5173` and `127.0.0.1:5173`; use one hostname consistently in the browser to keep cookies predictable.
