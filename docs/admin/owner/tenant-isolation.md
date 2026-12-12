# Tenant isolation

`owner.access` resolves organization membership from the authenticated user and validates optional hotel selection against membership/owner scope. Cross-organization IDs are rejected. Database, Redis, export, WebSocket and file-isolation tests remain blocked until an isolated PostgreSQL/Redis environment is available.
