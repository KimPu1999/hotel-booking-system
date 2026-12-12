<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class FinanceAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user(); abort_unless($user, 401, 'Authentication is required.'); abort_unless(($user->status ?? null) === 'active' && $user->email_verified_at, 403, 'An active verified account is required.'); abort_unless($user->mfa_enabled_at, 403, 'MFA enrollment is required.');
        $orgId = $request->header('X-Organization-ID') ?: $request->input('organization_id'); $query = DB::table('organization_memberships as m')->join('organizations as o', 'o.id', '=', 'm.organization_id')->where('m.user_id', $user->id)->whereNull('o.deleted_at'); if ($orgId) $query->where('o.id', $orgId); $org = $query->select(['o.*', 'm.id as membership_id'])->first(); abort_unless($org, 403, 'Organization membership is not authorized.');
        $roles = DB::table('membership_role_assignments as a')->join('roles as r', 'r.id', '=', 'a.role_id')->where('a.organization_membership_id', $org->membership_id)->pluck('r.name')->map(fn ($name) => strtolower(str_replace([' ', '-'], '_', $name)))->all(); $allowed = ['finance_director', 'finance_manager', 'financial_controller', 'chief_accountant', 'accountant', 'accounts_receivable_officer', 'accounts_payable_officer', 'cashier', 'night_auditor', 'treasury_manager', 'procurement_manager', 'payroll_manager', 'asset_manager', 'financial_auditor', 'hotel_owner', 'hotel_manager']; abort_unless(array_intersect($roles, $allowed), 403, 'Finance access is not authorized.');
        $request->attributes->set('finance.organization', $org); $request->attributes->set('finance.roles', $roles); return $next($request);
    }
}
