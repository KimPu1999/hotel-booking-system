# Privilege Escalation Verification

Source-level protections added: customer users are excluded from administrator directory queries; non-platform administrators cannot change platform roles; suspension is restricted to platform administrators; the last active platform super administrator cannot be suspended through the new endpoint; permission simulation is read-only and restricted; session revocation is scoped.

Direct HTTP, isolated PostgreSQL, concurrent role, self-approval, temporary-access expiry, token, WebSocket, and cross-tenant tests remain unverified.
