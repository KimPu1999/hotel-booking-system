<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess as Access;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && Access::isAdmin($user), 403, 'Administrator access is required.');
        if (in_array($user->platform_role ?? null, config('admin.mfa_required_roles'), true) && ! $user->mfa_enabled_at && ! $request->is('api/v1/admin/auth/mfa/*')) {
            abort(403, 'MFA enrollment is required.');
        }

        return $next($request);
    }
}
