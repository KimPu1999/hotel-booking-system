<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class AdminAccess
{
    public static function isAdmin(object $user): bool
    {
        return ($user->platform_role ?? 'customer') !== 'customer'
            && ! in_array($user->status ?? 'disabled', ['suspended', 'disabled'], true);
    }

    public static function isPlatformAdmin(object $user): bool
    {
        return in_array($user->platform_role ?? null, ['super_admin', 'platform_admin'], true);
    }

    public static function permissions(object $user): array
    {
        if (self::isPlatformAdmin($user)) {
            return DB::table('permissions')->pluck('name')->all();
        }

        $platform = DB::table('platform_role_assignments as pra')
            ->join('role_permissions as rp', 'rp.role_id', '=', 'pra.role_id')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->where('pra.user_id', $user->id)
            ->pluck('p.name');
        $organization = DB::table('organization_memberships as om')
            ->join('membership_role_assignments as mra', 'mra.organization_membership_id', '=', 'om.id')
            ->join('role_permissions as rp', 'rp.role_id', '=', 'mra.role_id')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->where('om.user_id', $user->id)
            ->pluck('p.name');
        $hotel = DB::table('hotel_memberships as hm')
            ->join('membership_role_assignments as mra', 'mra.hotel_membership_id', '=', 'hm.id')
            ->join('role_permissions as rp', 'rp.role_id', '=', 'mra.role_id')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->where('hm.user_id', $user->id)
            ->pluck('p.name');

        return $platform->merge($organization)->merge($hotel)->unique()->values()->all();
    }

    public static function can(object $user, string $permission): bool
    {
        return self::isPlatformAdmin($user) || in_array($permission, self::permissions($user), true);
    }

    public static function roles(object $user): array
    {
        $roles = DB::table('platform_role_assignments as a')
            ->join('roles as r', 'r.id', '=', 'a.role_id')
            ->where('a.user_id', $user->id)
            ->get(['r.name', 'r.scope'])
            ->map(fn ($role) => ['name' => $role->name, 'scope' => $role->scope, 'workspace' => 'platform'])
            ->all();

        $roles = array_merge($roles, DB::table('organization_memberships as m')
            ->join('membership_role_assignments as a', 'a.organization_membership_id', '=', 'm.id')
            ->join('roles as r', 'r.id', '=', 'a.role_id')
            ->join('organizations as o', 'o.id', '=', 'm.organization_id')
            ->where('m.user_id', $user->id)
            ->get(['r.name', 'r.scope', 'o.name as workspace'])
            ->map(fn ($role) => ['name' => $role->name, 'scope' => $role->scope, 'workspace' => $role->workspace])
            ->all());

        $roles = array_merge($roles, DB::table('hotel_memberships as m')
            ->join('membership_role_assignments as a', 'a.hotel_membership_id', '=', 'm.id')
            ->join('roles as r', 'r.id', '=', 'a.role_id')
            ->join('hotels as h', 'h.id', '=', 'm.hotel_id')
            ->where('m.user_id', $user->id)
            ->get(['r.name', 'r.scope', 'h.name as workspace'])
            ->map(fn ($role) => ['name' => $role->name, 'scope' => $role->scope, 'workspace' => $role->workspace])
            ->all());

        if (self::isPlatformAdmin($user)) {
            array_unshift($roles, ['name' => $user->platform_role, 'scope' => 'platform', 'workspace' => 'platform']);
        } elseif (! $roles && ($user->platform_role ?? 'customer') !== 'customer') {
            $roles[] = ['name' => $user->platform_role, 'scope' => 'platform', 'workspace' => 'platform'];
        }

        return collect($roles)->unique(fn (array $role) => implode('|', $role))->values()->all();
    }

    public static function organizations(object $user)
    {
        $query = DB::table('organizations')->whereNull('deleted_at');
        if (! self::isPlatformAdmin($user)) {
            $query->whereIn('id', DB::table('organization_memberships')->where('user_id', $user->id)->pluck('organization_id'));
        }
        return $query->orderBy('name')->get();
    }

    public static function hotels(object $user, ?string $organizationId = null)
    {
        $query = DB::table('hotels')->whereNull('deleted_at');
        if ($organizationId) $query->where('organization_id', $organizationId);
        if (! self::isPlatformAdmin($user)) {
            $ids = DB::table('hotel_memberships')->where('user_id', $user->id)->pluck('hotel_id');
            $orgIds = DB::table('organization_memberships')->where('user_id', $user->id)->pluck('organization_id');
            $query->where(function ($scope) use ($ids, $orgIds): void { $scope->whereIn('id', $ids)->orWhereIn('organization_id', $orgIds); });
        }
        return $query->orderBy('name')->get();
    }
}
