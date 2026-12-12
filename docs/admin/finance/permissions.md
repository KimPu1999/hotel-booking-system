# Finance Authorization

Finance roles and permissions were added to `AdminFoundationSeeder`. Finance routes use both `FinanceAccess` and the existing `admin.permission` middleware. Organization selection is constrained by the authenticated user's organization membership; an `X-Organization-ID` or `organization_id` value cannot escape that membership boundary.

Sensitive requirements: verified active account, MFA, finance/owner role, least-privilege endpoint permission, and server-side tenant filtering. Frontend navigation is convenience only and is not an authorization boundary.
