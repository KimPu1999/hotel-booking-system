# RBAC and workspace repair

The previous empty sidebar was caused by empty RBAC seed data, not by a missing frontend permission fallback. The idempotent admin seeder now creates UUID roles/permissions, role-permission mappings, and platform role assignments while preserving existing records. The frontend requires an actual permission returned by the API.

The bootstrap endpoint returns the authenticated administrator, effective permissions, and authorized platform/organization/hotel workspaces. No fabricated workspace is inserted.
