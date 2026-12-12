<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminFoundationSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Platform Super Admin', 'scope' => 'platform'], ['name' => 'Organization Admin', 'scope' => 'organization'], ['name' => 'Hotel Owner', 'scope' => 'hotel'], ['name' => 'Hotel Manager', 'scope' => 'hotel'], ['name' => 'Reservation Manager', 'scope' => 'hotel'], ['name' => 'Receptionist', 'scope' => 'hotel'], ['name' => 'Finance Manager', 'scope' => 'organization'], ['name' => 'Accountant', 'scope' => 'organization'], ['name' => 'HR Manager', 'scope' => 'organization'], ['name' => 'HR Director', 'scope' => 'organization'], ['name' => 'HR Officer', 'scope' => 'organization'], ['name' => 'Payroll Manager', 'scope' => 'organization'], ['name' => 'Payroll Officer', 'scope' => 'organization'], ['name' => 'Recruitment Officer', 'scope' => 'organization'], ['name' => 'Housekeeping Manager', 'scope' => 'hotel'], ['name' => 'Maintenance Manager', 'scope' => 'hotel'], ['name' => 'Marketing Manager', 'scope' => 'organization'], ['name' => 'Support Agent', 'scope' => 'organization'], ['name' => 'Auditor', 'scope' => 'organization'], ['name' => 'Staff', 'scope' => 'hotel'],
        ];
        $permissions = ['dashboard.view','users.view','users.invite','users.manage','users.update','users.suspend','users.revoke_sessions','roles.view','roles.create','roles.update','roles.assign','roles.manage','permissions.view','permissions.manage','organizations.view','organizations.manage','hotels.view','hotels.create','hotels.update','hotels.manage','hotels.publish','rooms.view','rooms.create','rooms.update','reservations.view','reservations.create','reservations.update','reservations.cancel','front_desk.check_in','front_desk.check_out','payments.view','payments.record','refunds.request','refunds.approve','accounting.view','accounting.post','accounting.reverse','employees.view','employees.manage','payroll.prepare','payroll.approve','security.view','security.manage','audit_logs.view','platform.dashboard.view','platform.organizations.view','platform.organizations.create','platform.organizations.update','platform.organizations.approve','platform.organizations.suspend','platform.hotels.view','platform.hotels.review','platform.hotels.approve','platform.hotels.publish','platform.administrators.view','platform.administrators.manage','platform.customers.view','platform.customers.manage','platform.reservations.monitor','platform.subscriptions.view','platform.subscriptions.manage','platform.billing.view','platform.billing.manage','platform.commissions.view','platform.commissions.manage','platform.revenue.view','platform.content.manage','platform.marketing.manage','platform.reviews.moderate','platform.support.manage','platform.announcements.manage','platform.system.view','platform.security.manage','platform.audit_logs.view','platform.feature_flags.manage','platform.settings.manage','platform.reports.export','organization.view','organization.update','organization.audit_logs.view','inventory.view','inventory.manage','pricing.view','pricing.manage','finance.revenue.view','finance.expenses.view','finance.expenses.approve','accounting.reports.view','accounting.consolidation.view','subscription.view','subscription.manage','branding.manage','domains.manage','reports.export','hotel.dashboard.view','hotel.operations.view','hotel.profile.view','hotel.profile.update','rooms.status.view','front_desk.view','guests.view','guests.manage','housekeeping.view','housekeeping.assign','housekeeping.inspect','maintenance.view','maintenance.manage','employees.schedule','attendance.view','attendance.approve','finance.payments.view','cashier.shifts.view','cashier.shifts.approve','night_audit.view','night_audit.execute','hotel.settings.manage','hotel.audit_logs.view','front_desk.dashboard.view','front_desk.operations.view','rooms.availability.view','rooms.assign','rooms.transfer','reservations.create','reservations.modify','reservations.cancel.request','stays.check_in','stays.check_out','stays.extend','stays.upgrade.request','guests.create','guests.update','guests.register','folios.view','folios.charges.create','payments.view','payments.record','payments.proofs.submit','deposits.collect','deposits.apply.request','refunds.request','guest_requests.create','guest_requests.view','front_desk.reports.view','front_desk.reports.export','housekeeping.dashboard.view','housekeeping.tasks.view','housekeeping.tasks.create','housekeeping.tasks.assign','housekeeping.tasks.start','housekeeping.tasks.complete','housekeeping.tasks.cancel','housekeeping.inspections.view','housekeeping.inspections.perform','housekeeping.inspections.approve','maintenance.dashboard.view','maintenance.requests.create','maintenance.requests.view','maintenance.work_orders.assign','maintenance.work_orders.start','maintenance.work_orders.complete','maintenance.work_orders.approve','maintenance.preventive.manage','maintenance.inventory_blocks.manage','operations.reports.view','operations.reports.export','hr.dashboard.view','hr.employees.view','hr.employees.create','hr.employees.update','hr.employees.archive','hr.departments.manage','hr.designations.manage','hr.contracts.manage','hr.recruitment.view','hr.recruitment.manage','hr.onboarding.manage','hr.attendance.view','hr.attendance.manage','hr.attendance.correct','hr.attendance.approve','hr.shifts.manage','hr.shifts.approve','hr.leave.view','hr.leave.request','hr.leave.approve','hr.leave.manage','hr.overtime.request','hr.overtime.approve','hr.salary.view','hr.salary.manage','hr.salary.approve','hr.payroll.view','hr.payroll.calculate','hr.payroll.review','hr.payroll.approve','hr.payroll.post','hr.payslips.view_authorized','hr.performance.manage','hr.training.manage','hr.documents.view_sensitive','hr.documents.manage','hr.reports.view','hr.reports.export'];

        foreach ($roles as $role) DB::table('roles')->updateOrInsert(['name' => $role['name']], $role + ['created_at' => now(), 'updated_at' => now()]);
        foreach ($permissions as $permission) DB::table('permissions')->updateOrInsert(['name' => $permission], ['name' => $permission, 'scope' => explode('.', $permission)[0], 'created_at' => now(), 'updated_at' => now()]);

        $superAdmin = DB::table('roles')->where('name', 'Platform Super Admin')->first();
        if ($superAdmin) {
            $permissionIds = DB::table('permissions')->pluck('id');
            foreach ($permissionIds as $permissionId) DB::table('role_permissions')->updateOrInsert(['role_id' => $superAdmin->id, 'permission_id' => $permissionId]);
        }

        $ownerPermissionMap = [
            'Organization Admin' => ['organization.', 'hotels.', 'rooms.', 'inventory.', 'pricing.', 'reservations.', 'finance.', 'accounting.', 'employees.', 'payroll.', 'marketing.', 'subscription.', 'branding.', 'domains.', 'reports.'],
            'Hotel Owner' => ['organization.view', 'hotels.', 'rooms.', 'inventory.', 'pricing.', 'reservations.', 'finance.revenue.', 'accounting.reports.', 'employees.view', 'payroll.view', 'marketing.', 'subscription.view', 'branding.', 'domains.', 'reports.'],
            'Finance Manager' => ['organization.view', 'hotels.view', 'finance.', 'accounting.', 'payroll.view', 'reports.'],
            'Accountant' => ['organization.view', 'hotels.view', 'finance.', 'accounting.', 'reports.'],
            'Hotel Manager' => ['hotel.', 'rooms.', 'inventory.', 'pricing.', 'reservations.', 'front_desk.', 'guests.', 'housekeeping.', 'maintenance.', 'employees.view', 'employees.schedule', 'attendance.view', 'finance.revenue.view', 'finance.payments.view', 'cashier.shifts.view', 'night_audit.view', 'reports.'],
            'Receptionist' => ['front_desk.', 'reservations.', 'rooms.availability.view', 'rooms.status.view', 'rooms.assign', 'rooms.transfer', 'guests.', 'stays.', 'folios.view', 'payments.view', 'payments.record', 'deposits.collect', 'guest_requests.', 'front_desk.reports.'],
            'Housekeeping Manager' => ['housekeeping.', 'maintenance.requests.view', 'maintenance.requests.create', 'operations.reports.'],
            'Maintenance Manager' => ['maintenance.', 'housekeeping.tasks.view', 'operations.reports.'],
            'HR Manager' => ['hr.'],
            'HR Director' => ['hr.'],
            'HR Officer' => ['hr.dashboard.view', 'hr.employees.', 'hr.departments.manage', 'hr.attendance.', 'hr.leave.', 'hr.reports.'],
            'Payroll Manager' => ['hr.dashboard.view', 'hr.employees.view', 'hr.payroll.', 'hr.salary.', 'hr.reports.'],
            'Payroll Officer' => ['hr.dashboard.view', 'hr.employees.view', 'hr.payroll.view', 'hr.payroll.calculate', 'hr.payroll.review', 'hr.reports.view'],
        ];
        foreach ($ownerPermissionMap as $roleName => $prefixes) {
            $role = DB::table('roles')->where('name', $roleName)->first();
            if (! $role) continue;
            $permissionIds = DB::table('permissions')->where(function ($query) use ($prefixes): void { foreach ($prefixes as $prefix) $query->orWhere('name', 'like', str_ends_with($prefix, '.') ? $prefix.'%' : $prefix); })->pluck('id');
            foreach ($permissionIds as $permissionId) DB::table('role_permissions')->updateOrInsert(['role_id' => $role->id, 'permission_id' => $permissionId]);
        }
    }
}
