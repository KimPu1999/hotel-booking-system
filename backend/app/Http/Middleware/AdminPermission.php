<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess as Access;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        abort_unless($request->user() && Access::can($request->user(), $permission), 403, 'Permission denied.');

        return $next($request);
    }
}
