# Admin role and permission matrix

| Role | Scope | Intended permissions |
|---|---|---|
| Platform Super Admin | Platform | All permissions and all tenant contexts |
| Organization Admin | Organization | Organization, hotel, users, roles, reporting within assigned organization |
| Hotel Owner | Hotel | Hotel, rooms, reservations, finance views within assigned hotels |
| Hotel Manager | Hotel | Hotel operations, rooms, reservations, housekeeping, maintenance |
| Reservation Manager | Hotel | Reservations, booking holds, availability, guest operations |
| Receptionist | Hotel | Front desk check-in/check-out and guest-facing reservation operations |
| Finance Manager | Organization | Payments, refunds, accounting, financial approvals |
| Accountant | Organization | Accounting view/post/reconcile operations as assigned |
| HR Manager | Organization | Employees, departments, attendance, payroll workflows |
| Housekeeping Manager | Hotel | Housekeeping tasks and room status operations |
| Maintenance Manager | Hotel | Maintenance and operational work orders |
| Marketing Manager | Organization | Offers, promotions, coupons, loyalty, reviews |
| Support Agent | Organization | Notifications, support tickets, FAQ operations |
| Auditor | Organization | Read-only audit and authorized reporting |
| Staff | Hotel | Only explicitly assigned operational permissions |

## Permission sources

Effective permissions are resolved server-side from platform role assignments, organization membership role assignments, and hotel membership role assignments. The frontend never acts as the authorization boundary.

## Sensitive operations

Financial posting, reversal, refund approval, role assignment, and super-admin status changes require server-side permission checks. Maker-checker approval workflows remain a follow-up implementation for financial mutation endpoints.
