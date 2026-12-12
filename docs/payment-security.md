# Payment security

Raw card numbers and CVV are never stored. Provider credentials use references rather than API responses. Merchant configuration is tenant-scoped, masked, audited, and disabled until verified. Payment operations require idempotency keys and server-side reservation ownership.

