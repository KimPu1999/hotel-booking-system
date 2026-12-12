<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DepartmentAccess
{
    public function handle(Request $request, Closure $next, string $department): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Authentication is required.');
        abort_unless(($user->status ?? null) === 'active' && $user->email_verified_at, 403, 'An active verified account is required.');
        abort_unless($user->mfa_enabled_at, 403, 'MFA enrollment is required.');
        $hotelId = $request->header('X-Hotel-ID') ?: $request->input('hotel_id');
        abort_unless($hotelId, 422, 'A hotel context is required.');
        $membership = DB::table('hotel_memberships as hm')->join('hotels as h', 'h.id', '=', 'hm.hotel_id')->join('organizations as o', 'o.id', '=', 'h.organization_id')->where('hm.user_id', $user->id)->where('hm.hotel_id', $hotelId)->whereNull('h.deleted_at')->select(['hm.id as membership_id', 'h.*', 'o.name as organization_name'])->first();
        abort_unless($membership, 403, 'Hotel membership is not authorized.');
        $roles = DB::table('membership_role_assignments as a')->join('roles as r', 'r.id', '=', 'a.role_id')->where('a.hotel_membership_id', $membership->membership_id)->pluck('r.name')->map(fn ($name) => strtolower(str_replace([' ', '-'], '_', $name)))->all();
        $allowed = $department === 'housekeeping' ? ['housekeeping_supervisor', 'housekeeping_manager', 'housekeeping_staff', 'hotel_manager', 'hotel_owner'] : ['maintenance_manager', 'maintenance_technician', 'hotel_manager', 'hotel_owner'];
        abort_unless(array_intersect($roles, $allowed), 403, 'Department access is not authorized.');
        $request->attributes->set('department.hotel', $membership);
        $request->attributes->set('department.roles', $roles);
        $request->attributes->set('department.name', $department);
        return $next($request);
    }
}
