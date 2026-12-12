# Reconciliation Boundary

The reconciliation endpoint currently returns trial-balance totals and explicit review states. Database-backed payment-to-ledger and invoice-to-payment allocation reconciliation could not be verified because PostgreSQL was unreachable at `127.0.0.1:5433` during Phase 08 verification.

The dashboard's asset balance is intentionally labeled as an asset-account balance, not a cash-only balance. Bank, cashier, deposits, refunds, tax, and multi-currency settlement require dedicated source tables and workflows before they can be reported as reconciled.
