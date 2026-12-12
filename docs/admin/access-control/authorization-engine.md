# Authorization Engine

The current canonical decision path is authenticated user → active account → MFA policy → membership middleware where required → `AdminAccess::permissions` → `AdminPermission` endpoint permission → controller resource-scope query. Existing modules remain protected by their established middleware. Phase 10 does not claim a complete ABAC, explicit-deny, approval-policy, or role-inheritance engine because those records are not currently available.
