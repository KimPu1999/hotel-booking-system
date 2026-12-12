# Tenant isolation

Admin organization and hotel queries resolve scope from authenticated memberships on the server. Platform admins receive platform scope; other administrators are constrained by organization and hotel memberships. Client-supplied organization/hotel context is filtered through those server-side scopes.
