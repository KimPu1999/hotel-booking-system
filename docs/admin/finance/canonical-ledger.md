# Canonical Ledger Decision

The inspected schema already contains `legal_entities`, `accounting_books`, `fiscal_years`, `accounting_periods`, `chart_accounts`, `journal_entries`, and `journal_lines`. Those tables are retained as the canonical general ledger.

No duplicate finance ledger migration was added. This prevents divergent balances and preserves Phase 01–07 data and posting behavior. Any future finance write workflow must use the same journal-entry service and enforce balanced double-entry, idempotency, approval state transitions, period locks, actor identity, and audit events.
