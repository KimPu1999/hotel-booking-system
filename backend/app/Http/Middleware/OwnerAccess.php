<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class OwnerAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Authentication is required.');
        abort_unless(($user->status ?? null) === 'active', 403, 'The account is not active.');
        abort_unless($user->email_verified_at, 403, 'A verified email is required.');
        abort_unless($user->mfa_enabled_at, 403, 'MFA enrollment is required.');

        $organizationId = $request->header('X-Organization-ID') ?: $request->input('organization_id');
        $organizationQuery = DB::table('organization_memberships as m')
            ->join('organizations as o', 'o.id', '=', 'm.organization_id')
            ->where('m.user_id', $user->id)
            ->whereNull('o.deleted_at');
        if ($organizationId) $organizationQuery->where('o.id', $organizationId);
        $organization = $organizationQuery->select('o.*')->first();
        abort_unless($organization, 403, 'Organization access is not authorized.');

        $roleNames = DB::table('membership_role_assignments as a')
            ->join('roles as r', 'r.id', '=', 'a.role_id')
            ->join('organization_memberships as m', 'm.id', '=', 'a.organization_membership_id')
            ->where('m.user_id', $user->id)->where('m.organization_id', $organization->id)
            ->pluck('r.name')->map(fn ($name) => strtolower(str_replace([' ', '-'], '_', $name)))->all();
        abort_unless(array_intersect($roleNames, ['organization_admin', 'hotel_owner', 'hotel_manager', 'finance_manager', 'accountant', 'hr_manager', 'marketing_manager', 'support_agent', 'auditor', 'staff']), 403, 'Owner workspace access is not authorized.');

        $hotelId = $request->header('X-Hotel-ID') ?: $request->input('hotel_id');
        $hotelQuery = DB::table('hotels')->where('organization_id', $organization->id)->whereNull('deleted_at');
        if ($hotelId) $hotelQuery->where('id', $hotelId);
        $hotel = $hotelQuery->first();
        if ($hotelId) {
            $direct = DB::table('hotel_memberships')->where('hotel_id', $hotelId)->where('user_id', $user->id)->exists();
            abort_unless($hotel && ($direct || in_array('organization_admin', $roleNames, true) || in_array('hotel_owner', $roleNames, true)), 403, 'Hotel access is not authorized.');
        }

        $request->attributes->set('owner.organization', $organization);
        $request->attributes->set('owner.role_names', $roleNames);
        $request->attributes->set('owner.hotel', $hotel);
        return $next($request);
    }
}
