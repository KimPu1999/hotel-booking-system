# Physical ERD boundary

The following ERD documents the relationships explicitly declared by the migration source for the core booking path. It is not a claim that these tables exist in a live database; live existence and cardinality remain unverified.

```mermaid
erDiagram
  ORGANIZATIONS ||--o{ HOTELS : owns
  USERS ||--o{ ORGANIZATION_MEMBERSHIPS : joins
  USERS ||--o{ HOTEL_MEMBERSHIPS : joins
  HOTELS ||--o{ ROOM_TYPES : sells
  ROOM_TYPES ||--o{ ROOM_TYPE_DAILY_INVENTORY : has
  USERS ||--o{ BOOKING_SESSIONS : creates
  BOOKING_SESSIONS ||--o{ BOOKING_HOLDS : receives
  BOOKING_HOLDS ||--o{ BOOKING_HOLD_ITEMS : contains
  BOOKING_HOLDS ||--o{ RESERVATIONS : converts
  USERS ||--o{ RESERVATIONS : books
  HOTELS ||--o{ RESERVATIONS : serves
  RESERVATIONS ||--o{ RESERVATION_ROOMS : contains
  RESERVATIONS ||--o{ PAYMENT_INTENTS : requires
  PAYMENT_INTENTS ||--o{ PAYMENT_TRANSACTIONS : records
  PAYMENT_TRANSACTIONS ||--o{ PAYMENT_REFUNDS : refunds
  USERS ||--o{ NOTIFICATIONS : receives
  NOTIFICATIONS ||--o{ NOTIFICATION_DELIVERIES : delivers
  USERS ||--o{ SUPPORT_TICKETS : opens
  SUPPORT_TICKETS ||--o{ CONVERSATIONS : has
  CONVERSATIONS ||--o{ CONVERSATION_MESSAGES : contains
  USERS ||--o{ CONVERSATION_MESSAGES : sends
```

Module ERDs should be generated from the same live catalog query after PostgreSQL access is available; proposed or inferred relationships are deliberately not presented as physical facts here.
