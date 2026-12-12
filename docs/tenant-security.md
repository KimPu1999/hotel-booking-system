# Tenant security

Every organization/hotel context must be checked against the authenticated user's memberships and role assignments. Client-provided context, route IDs, query IDs, and cached permissions are untrusted. Permission caches must include tenant IDs and be invalidated after membership or role changes. Full policy middleware and isolation tests remain Phase 04 prerequisites.

