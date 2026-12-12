# Protected Route Audit

Laravel private routes use Sanctum or web session plus role/permission middleware. Public web protected paths redirect unauthenticated users. MFA setup/verification routes are the only restricted pre-MFA workflow; business dashboard APIs remain protected.
