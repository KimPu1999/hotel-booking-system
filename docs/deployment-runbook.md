# LUXORA deployment runbook

## Release gate

Run `bash scripts/deployment/preflight.sh` from the repository root. Do not proceed when any prerequisite is blocked. Confirm Phase 23 evidence, database restore evidence, tenant/security tests, payment/refund reconciliation, and a reviewed migration plan before deployment approval.

## Image and configuration flow

Build immutable backend and admin images from reviewed commits. Supply production environment files through a secret manager or protected deployment system; never commit them or pass secrets as image build arguments. Scan images and record image digests before promotion.

## Database and workers

Take and verify a backup before migrations. Run migrations from a one-shot release task, then start PHP-FPM, queue workers, scheduler, and WebSocket services only after health checks pass. The current Compose template does not yet define queue/scheduler/WebSocket processes because the Laravel runtime and `artisan` entry point are missing.

## Rollback

Stop promotion, retain the previous image digest, and restore application traffic to the previous compatible release. Do not automatically roll back database migrations or financial records. Use the Phase 15 restore runbook for isolated recovery and reconcile reservations, inventory, payments, refunds, and ledger data before resuming writes.

## Observability and smoke tests

Verify API health/readiness, admin static assets, database connectivity, Redis connectivity, queue depth, error rate, request IDs, login, protected-route rejection, reservation hold creation, and payment-provider-disabled behavior. Record real responses and timestamps; do not substitute expected values for observed evidence.
