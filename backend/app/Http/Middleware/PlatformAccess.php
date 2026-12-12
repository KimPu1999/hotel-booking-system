<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PlatformAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && AdminAccess::isPlatformAdmin($user) && AdminAccess::isAdmin($user), 403, 'Platform administrator access is required.');
        abort_if(in_array($user->platform_role, config('admin.mfa_required_roles'), true) && ! $user->mfa_enabled_at, 403, 'MFA enrollment is required.');
        return $next($request);
    }
}
