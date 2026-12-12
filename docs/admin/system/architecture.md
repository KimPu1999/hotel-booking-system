# LUXORA System Control Center Architecture

Phase 11 adds a protected, read-only system-control foundation over the existing Laravel configuration and infrastructure adapters. `SystemAccess` requires an active administrator, MFA, and a platform system role. `SystemController` reports measured PostgreSQL/Redis probes, configured queue/cache/mail/broadcast drivers, a redacted settings registry, integration status, and production-readiness blockers.

No raw SQL console, shell execution, secret export, generic cache flush, production restore, payment charge, DNS mutation, or deployment action is exposed. Settings stored only in environment/config are read-only in this phase because a versioned settings registry table does not exist in the inspected schema.
