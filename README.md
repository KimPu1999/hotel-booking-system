# LUXORA Hotel Booking System

Phase 01 monorepo foundation for LUXORA Luxury Hotel & Resort.

This repository contains the architecture, API contracts, tenant-aware database design, admin shell, Flutter shell, development infrastructure, and documentation for Phase 01. Business modules such as room inventory, bookings, and payments are intentionally not implemented.

The current environment could not download Composer packages and does not have Flutter, Docker, or Redis installed. See [docs/phase-01-report.md](docs/phase-01-report.md) for exact verification results and blockers.

## Layout

- `backend/` Laravel API foundation
- `admin/` React + TypeScript + Vite admin foundation
- `mobile/` Flutter application foundation
- `infrastructure/` Docker configuration
- `docs/` architecture, security, API, database, and setup notes

## Quick start

```bash
cp backend/.env.example backend/.env
cp admin/.env.example admin/.env
cd backend && composer install && php artisan key:generate && php artisan migrate --seed
cd ../admin && npm ci && npm run dev
```

