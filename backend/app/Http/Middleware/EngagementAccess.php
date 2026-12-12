<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EngagementAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Authentication is required.');
        abort_unless(($user->status ?? null) === 'active' && $user->email_verified_at, 403, 'An active verified account is required.');
        abort_unless($user->mfa_enabled_at, 403, 'MFA enrollment is required.');

        $organizationId = $request->header('X-Organization-ID') ?: $request->input('organization_id');
        $query = DB::table('organization_memberships as m')->join('organizations as o', 'o.id', '=', 'm.organization_id')->where('m.user_id', $user->id)->whereNull('o.deleted_at');
        if ($organizationId) $query->where('o.id', $organizationId);
        $organization = $query->select(['o.*', 'm.id as membership_id'])->first();
        abort_unless($organization, 403, 'Organization membership is not authorized.');

        $roles = DB::table('membership_role_assignments as a')->join('roles as r', 'r.id', '=', 'a.role_id')->where('a.organization_membership_id', $organization->membership_id)->pluck('r.name')->map(fn ($name) => strtolower(str_replace([' ', '-'], '_', $name)))->all();
        $allowed = ['marketing_director', 'marketing_manager', 'campaign_manager', 'crm_manager', 'crm_specialist', 'content_manager', 'social_media_manager', 'loyalty_manager', 'reputation_manager', 'customer_support_manager', 'support_supervisor', 'support_agent', 'customer_success_manager', 'marketing_analyst', 'organization_admin', 'hotel_owner', 'hotel_manager', 'auditor'];
        abort_unless(array_intersect($roles, $allowed), 403, 'Marketing and support access is not authorized.');

        $request->attributes->set('engagement.organization', $organization);
        $request->attributes->set('engagement.roles', $roles);
        return $next($request);
    }
}
