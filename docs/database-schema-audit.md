# Database Schema Audit

Source inventory: 22 Laravel migration files. All foundation entities use UUID primary keys in the inspected migrations. Foreign UUID columns are used for UUID references; nullable references are declared nullable before `SET NULL` actions.

Confirmed repairs:

- `destinations.id` is UUID primary; `parent_id` is nullable UUID and its FK is added after table creation.
- `promotions.campaign_id` is nullable UUID and explicitly references `marketing_campaigns.id`.

Live primary keys, unique constraints, existing rows, applied migration history, and duplicate database-side constraint/index names could not be inspected because PostgreSQL at `127.0.0.1:5433` is unreachable. No existing schema was modified.
