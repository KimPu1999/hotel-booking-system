# Database Dependency Graph

Migration order is timestamped `2026_01_01` through `2026_01_22` across 22 migration files. The foundational graph begins with `users`, `organizations`, `hotels`, roles, permissions, and memberships; then discovery/content; room/catalog; inventory; reservations; payments; customer experience; marketing/loyalty; notifications; accounting; groups/admin/platform/owner/operations/HR.

Important edges verified from source:

```text
organizations -> hotels -> room_categories -> room_types -> reservations
users -> memberships/roles/sessions/tokens -> reservations
marketing_campaigns -> promotions -> coupons -> redemptions
destinations -> destinations.parent_id (self-reference)
departments -> employees -> payroll/attendance/leave
legal_entities -> accounting_books -> fiscal_years -> accounting_periods
```

The marketing edge was previously inferred incorrectly as `campaigns`; it now explicitly targets `marketing_campaigns`. The destination self-reference is created after the table and primary key exist. Live topological execution remains BLOCKED until PostgreSQL is reachable.
