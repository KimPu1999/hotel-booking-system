<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess as Access;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SystemAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && Access::isAdmin($user), 403, 'Administrator access is required.');
        abort_unless(in_array($user->platform_role ?? null, ['super_admin', 'platform_admin', 'platform_security_admin', 'platform_operations_admin'], true), 403, 'System center access is not authorized.');
        abort_unless($user->mfa_enabled_at, 403, 'MFA enrollment is required.');
        return $next($request);
    }
}
