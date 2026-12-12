# Database design

UUIDs identify domain entities. Organization and hotel memberships are unique per user and are the authorization boundary. Roles and permissions carry a scope (`platform`, `organization`, or `hotel`). Audit logs retain actor, tenant context, resource, request ID, action, and metadata.

Booking, room inventory, payment, invoice, and review tables are intentionally deferred to Phase 02 after the availability and financial invariants are agreed.

