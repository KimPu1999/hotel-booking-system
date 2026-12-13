# Blocker register

- PostgreSQL: resolved; Postgres.app server 18.7 accepts connections on 5433.
- Laravel API: resolved for local runtime; health returned HTTP 200.
- CSRF: resolved/verified; /sanctum/csrf-cookie returned HTTP 204.
- Customer/admin Vite: resolved; customer 3000 and admin 5173 returned HTTP 200.
- Redis: blocked; executable/service is not installed and Homebrew installation stalled on API download.
- Flutter/Docker: externally blocked because the SDK/tools are unavailable.
- Browser screenshots/cross-browser/load tests: not executed.
