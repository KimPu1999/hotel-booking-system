# Final missing features and release blockers

## Critical blockers

- Restore a complete Laravel 11 application: `artisan`, `bootstrap/app.php`, config, providers, middleware registration, exception handling, and test tree.
- Install and lock admin dependencies; complete TypeScript/Vite/Vitest verification.
- Install Flutter/Dart and run analyze/test/build on supported Android/iOS targets.
- Provide isolated PostgreSQL and Redis services; run migrations, integrity, concurrency, reconciliation, and restore tests.
- Implement server-side tenant policies, effective permissions, workspace APIs, admin CRUD, and dashboard aggregate endpoints.
- Implement and test MFA/TOTP for privileged accounts, rate limiting, webhook verification, and global security headers.
- Configure payment/email/push providers only through production secret management and sandbox verification.
- Create signed Android/iOS release configuration, privacy disclosures, store assets, and store accounts; none are present.

## Important gaps

- Staff/housekeeping/maintenance workflows, group reservations, front-desk check-in/out, folios, waitlists, payroll, procurement, tax, AP/AR, and financial reports remain incomplete.
- Queue workers, scheduler, WebSockets, transactional outbox, object storage/CDN, monitoring, alerting, and centralized logs are not operational.
- Production Compose is a template and is not a high-availability deployment.

## Decision

Public production launch, payment activation, and app-store submission are not authorized by the available evidence.
