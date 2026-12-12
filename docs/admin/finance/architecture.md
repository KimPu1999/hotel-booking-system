# LUXORA Finance Architecture

Phase 08 uses the existing organization-scoped accounting ledger as the financial source of truth. It does not introduce a second ledger or overwrite existing business data.

The finance read surface is provided by `FinanceAccess` and `FinanceController` under `/api/v1/admin/finance`. Access requires an authenticated active verified user, MFA, organization membership, an approved finance/owner role, and the endpoint permission.

The reporting layer reads legal entities, accounting books, fiscal years, accounting periods, chart accounts, journal entries, journal lines, invoices, reservations, and successful payment transactions. Reports are limited to posted journal entries and preserve source-currency minor units; mixed currencies are not converted or summed.

## Current scope

- organization context and accounting-book discovery
- dashboard metrics
- chart of accounts
- posted general ledger
- trial balance
- posted profit and loss
- accounting periods
- reconciliation review boundary

Posting, approval, period close, bank reconciliation, cashier shifts, tax filing, budgeting, fixed assets, and payroll posting remain separate workflows and are not represented as completed by this phase.
