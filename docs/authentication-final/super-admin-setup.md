# Super Admin Setup

Use the existing interactive command from `backend/`:

```bash
php artisan luxora:create-super-admin
```

It normalizes email, uses hidden password prompts, enforces the centralized 8–12 character creation policy, hashes the password, prevents duplicate email accounts, records an audit event, protects the last active super admin, and requires MFA enrollment. It must only be run after PostgreSQL migrations and connectivity are verified.
