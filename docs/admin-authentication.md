# Admin authentication

The admin preview includes a credential form that first requests `/sanctum/csrf-cookie`, then sends credentialed login requests to the session endpoint. It does not store bearer tokens. Server-side admin authorization must reject customer accounts. Mandatory MFA, session restoration, protected route wrappers, and account-security UI remain follow-up work.

