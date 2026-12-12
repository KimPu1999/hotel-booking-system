# Notifications

Phase 13 adds a tenant-aware notification inbox and delivery ledger. A notification is an in-app record; each channel delivery has its own status, deduplication key, provider reference, and retry-attempt history.

Supported lifecycle states are `queued`, `sent`, `delivered`, and provider/error states. A queued or submitted message is not treated as delivered. Provider callbacks must be idempotent and update the matching delivery by provider reference.

The API currently exposes authenticated notification listing, unread count, read, and read-all operations. Provider credentials and workers are intentionally not enabled in this repository.
