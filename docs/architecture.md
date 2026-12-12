# Architecture

LUXORA is a monorepo with independently managed Laravel, React/Vite, and Flutter applications. The API is versioned under `/api/v1`. The tenant boundary is organization → hotel, with memberships and scoped role assignments. Customers authenticate with revocable Sanctum tokens; the first-party admin uses Sanctum stateful sessions and CSRF.

Phase 01 intentionally stops at platform, identity, tenancy, design, and operational foundations.

