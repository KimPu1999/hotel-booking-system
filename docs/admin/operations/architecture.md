# Housekeeping and maintenance architecture

Department APIs use `/api/v1/admin/housekeeping` and `/api/v1/admin/maintenance`. `department.access` requires an active verified MFA-enrolled user, direct hotel membership and an allowed department role. Existing rooms, maintenance requests, inventory blocks and audit logs remain authoritative.
