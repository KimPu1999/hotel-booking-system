# Identity Model

One `users` record remains authoritative. Customer identity is separated by `platform_role`; administrator eligibility is separate from organization/hotel membership and role assignments. A membership may carry scoped role assignments. Passwords, MFA secrets, recovery hashes, and session credentials are not returned by the access-control APIs.
