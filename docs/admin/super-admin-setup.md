# Super-admin setup

Run `php artisan luxora:create-super-admin` from `backend/`. It prompts interactively for name, email, and hidden password confirmation. It refuses duplicate email accounts, explicitly confirms creation when another active super-admin exists, creates the account transactionally, records an audit event, and marks MFA enrollment as required.
