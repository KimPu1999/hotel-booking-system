# Production Readiness

Readiness is explicitly fail-closed for unavailable or unverified dependencies. Current checks include application, admin build, PostgreSQL, Redis, queue configuration, scheduler heartbeat, WebSocket configuration, backup restore evidence, and browser/security evidence. A `GO` decision is not emitted while any mandatory check is blocked, unverified, or not configured.
