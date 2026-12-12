# Database Dependency Audit

Verified source repairs: destinations self-FK creation order; promotions → `marketing_campaigns`; loyalty redemptions → `loyalty_rewards`; chart accounts self-FK creation order. The repository contains 22 timestamped migration files ordered `2026_01_01` through `2026_01_22`.

Live dependency execution remains dependent on PostgreSQL availability and actual migration history. No migration is manually marked complete.
