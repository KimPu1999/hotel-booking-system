# Security and audit

All platform endpoints require session authentication, platform-admin authorization, active admin status and MFA. Mutating organization, hotel and plan operations record actor, resource, action, request ID where available, and timestamp in the existing audit log. No public admin-registration path is introduced.
