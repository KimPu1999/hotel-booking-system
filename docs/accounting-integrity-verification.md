# Accounting Integrity Verification

The source migration preserves UUID chart-account IDs, nullable root-account parents, `ON DELETE RESTRICT`, accounting-book isolation, journal-entry/line relationships, debit/credit columns, and existing financial schema. Runtime balance, hierarchy-cycle, cross-tenant, and existing-row checks are pending a reachable isolated/test PostgreSQL database.
