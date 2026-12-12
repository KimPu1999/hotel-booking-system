# Security Audit

System access is restricted to active MFA-enabled platform system roles. Raw secrets, arbitrary SQL, shell commands, production restores, generic Redis flushes, real payment tests, and DNS mutations are not exposed. Live authorization, tenant, secret scanning, SSRF, upload, WebSocket, and failure-simulation tests remain unverified without infrastructure and browser tooling.
