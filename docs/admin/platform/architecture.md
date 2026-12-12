# Platform control center architecture

Platform routes live under `/api/v1/admin/platform`. `platform.access` requires an authenticated platform administrator with MFA enabled; `admin.permission` remains the permission boundary for each capability. The Phase 02 migration is additive and preserves existing organization, hotel, reservation, finance and identity data.

The current foundation covers cross-organization dashboard aggregates, organization lifecycle history, hotel approval/publication history, subscription plan/version storage, administrator/customer/reservation monitoring, and system health probes. Billing, commissions, content, support and reporting remain extension points over the existing Phase 03–25 modules.
