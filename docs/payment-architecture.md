# Payment architecture

Payment intents, attempts, immutable transactions, refunds, invoices, and receipts are separate records. Provider adapters implement a common capability interface; unsupported operations return configuration/capability errors. Reservation confirmation must depend on server-verified transactions, never a mobile callback.

