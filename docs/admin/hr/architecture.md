# HR architecture

HR APIs are under `/api/v1/admin/hr`. `hr.access` validates active verified MFA-enrolled users, organization membership and HR/payroll role scope. Employee, department, attendance, leave and payroll records are organization-scoped.
