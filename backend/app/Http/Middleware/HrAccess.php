<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class HrAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user(); abort_unless($user, 401, 'Authentication is required.'); abort_unless(($user->status ?? null) === 'active' && $user->email_verified_at, 403, 'An active verified account is required.'); abort_unless($user->mfa_enabled_at, 403, 'MFA enrollment is required.');
        $orgId = $request->header('X-Organization-ID') ?: $request->input('organization_id'); $query = DB::table('organization_memberships as m')->join('organizations as o', 'o.id', '=', 'm.organization_id')->where('m.user_id', $user->id)->whereNull('o.deleted_at'); if ($orgId) $query->where('o.id', $orgId); $org = $query->select(['o.*', 'm.id as membership_id'])->first(); abort_unless($org, 403, 'Organization membership is not authorized.');
        $roles = DB::table('membership_role_assignments as a')->join('roles as r', 'r.id', '=', 'a.role_id')->where('a.organization_membership_id', $org->membership_id)->pluck('r.name')->map(fn ($name) => strtolower(str_replace([' ', '-'], '_', $name)))->all(); $allowed = ['hr_director', 'hr_manager', 'hr_officer', 'recruitment_officer', 'payroll_manager', 'payroll_officer', 'department_manager', 'hotel_manager', 'hotel_owner']; abort_unless(array_intersect($roles, $allowed), 403, 'HR access is not authorized.');
        $request->attributes->set('hr.organization', $org); $request->attributes->set('hr.roles', $roles); return $next($request);
    }
}
