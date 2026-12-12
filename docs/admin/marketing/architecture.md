# Admin Phase 09 Marketing Architecture

Phase 09 reuses the Phase 11–13 customer experience, promotion, loyalty, notification, and support tables. No duplicate customer profile, promotion engine, loyalty ledger, or support engine was introduced.

`EngagementAccess` resolves an authorized organization membership, requires an active verified MFA-enabled account, and allows only marketing/support roles. Endpoint permissions remain enforced by the backend `admin.permission` middleware. Customer queries are restricted to customers with reservations in the selected organization.

The current implementation is a verified reporting and navigation foundation: context, marketing dashboard, authorized customer directory, campaign listing, loyalty summary, support dashboard, and ticket listing. Write workflows, delivery providers, live chat, campaign attribution, and reconciliation require additional source records and infrastructure verification.
