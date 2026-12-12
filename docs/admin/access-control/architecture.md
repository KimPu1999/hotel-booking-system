# LUXORA Access Control Architecture

Phase 10 reuses the canonical `users`, `organizations`, `hotels`, `organization_memberships`, `hotel_memberships`, `roles`, `permissions`, `role_permissions`, `membership_role_assignments`, `platform_role_assignments`, `sessions`, `login_attempts`, `admin_invitations`, and `audit_logs` tables.

`AdminAccess` authenticates active administrator accounts and enforces configured MFA. `AdminPermission` resolves effective role permissions. `AccessControlController` adds an organization-scoped governance read surface, safe administrator lifecycle operations, session revocation, and a read-only permission simulator. Frontend navigation is not a security boundary.

No duplicate RBAC engine or speculative governance migration was created. Temporary access, direct grants, explicit denies, policies, approvals, access reviews, service accounts, security alerts, and role versions are not present in the inspected schema and are explicitly labeled unavailable rather than fabricated.
