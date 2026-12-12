# Database inventory

## Verification boundary

The migration-defined inventory below is not a live PostgreSQL catalog dump. `backend/artisan` is absent, no PostgreSQL client connection was available, and there is no verified database instance in this workspace. Row counts, table/index sizes, `pg_stat_user_tables`, `pg_stat_user_indexes`, extensions, privileges, and schema drift are therefore **UNVERIFIED**.

## Migration-defined tables

| Module | Tables | Source |
|---|---|---|
| Identity/tenant | `users`, `organizations`, `hotels`, `organization_memberships`, `hotel_memberships`, `roles`, `permissions`, role assignment tables, `audit_logs` | 2026_01_01, 2026_01_02 |
| Auth/session | `password_reset_tokens`, `login_attempts`, `sessions`, `personal_access_tokens` | 2026_01_02 |
| Discovery/content | `hotel_categories`, category assignments, `destinations`, `amenities`, hotel amenities, `media_assets`, home page/version/section/banner tables, featured tables, `offers`, recently viewed hotels | 2026_01_03 |
| Rooms/pricing | `room_categories`, `room_types`, `buildings`, `floors`, `rooms`, bed/rate/meal/service/policy tables, room media/details/specifications/relations | 2026_01_04–2026_01_05 |
| Search/inventory | `room_type_daily_inventory`, inventory blocks/movements/reconciliation tables, stay restrictions, search analytics | 2026_01_06 |
| Booking/payment | booking sessions/holds/items/nights, `reservations`, reservation rooms/contacts/history/snapshots, payment intents/attempts/transactions/refunds, invoices/receipts, merchant/provider/policy tables, webhook events, idempotency keys | 2026_01_07–2026_01_08 |
| Customer/experience | customer profile/preferences/devices/guests/privacy/security/activity/consents, wishlists, reviews, alerts, rating summaries | 2026_01_09–2026_01_10 |
| Marketing/loyalty | campaigns, promotions/redemptions, coupons/redemptions, loyalty programs/accounts/transactions/rewards/redemptions, attribution | 2026_01_11 |
| Communication | notifications/templates/deliveries/attempts/preferences/device tokens, support categories/tickets/history, conversations/participants/messages | 2026_01_12 |

## Known schema risks

- Most migrations use compact anonymous classes and are syntactically checkable, but their database constraints cannot be verified without PostgreSQL.
- Some financial and operational relationships are represented by UUID columns without visible foreign keys in the migration source; this requires catalog comparison before adding constraints.
- The current schema mixes legacy `customer_devices` and Phase 13 `device_tokens`; they must not be merged or removed without consumer and data review.
- The Phase 15 index migration is additive and uses PostgreSQL `IF NOT EXISTS`; it has not been executed.
