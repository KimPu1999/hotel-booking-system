# Night audit

The additive migration introduces a durable hotel operational-date record, but preview/execution, idempotent posting, reconciliation and safe date advancement are not implemented without the canonical night-audit tables/services.
