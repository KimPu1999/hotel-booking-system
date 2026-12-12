# Phase 21 multi-hotel tenancy report

Implemented the verifiable tenancy slice:

- Added organization-scoped `hotel_groups` with unique group codes and soft deletion.
- Added nullable `hotels.hotel_group_id` with a foreign key to preserve independent hotels and support group portfolios.
- Added a booking-session tenant integrity check: the requested hotel must belong to the supplied organization and must not be soft-deleted.
- Preserved Phase 20 legal entities as the accounting ownership layer; hotel groups are organizational/reporting groupings, not legal entities.

The repository still lacks registered Laravel tenant middleware, policies/gates, workspace APIs, organization onboarding endpoints, subscription/billing models, platform admin APIs, effective-dated ownership, and live cross-tenant integration tests. The admin workspace selector remains unavailable until those APIs exist.

Verification: the new migration and reservation controller should pass PHP syntax checks; no migration was executed and no tenant data was modified. PostgreSQL constraint behavior and authorization tests could not run because the Laravel bootstrap, test suite, and database server are unavailable.

Status: **PARTIAL / NO-GO for production multi-tenant SaaS**.
