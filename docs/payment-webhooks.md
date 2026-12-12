# Payment webhooks

Webhook events must be signature-verified with provider-specific official SDKs, deduplicated by provider event ID, persisted before processing, and handled idempotently. No webhook is trusted merely because it contains a successful status. The current repository provides the event schema but not live provider verification.

