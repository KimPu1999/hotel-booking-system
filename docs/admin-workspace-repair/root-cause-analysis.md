# Root Cause Analysis

The empty sidebar was caused by missing RBAC seed data: live PostgreSQL contained 2 users but 0 roles, 0 permissions and 0 role mappings. The frontend correctly filtered navigation against an empty effective-permission response. The existing seeder also failed because UUID primary-key columns were not populated.
