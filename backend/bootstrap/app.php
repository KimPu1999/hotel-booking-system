<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias(['request.id' => App\Http\Middleware\RequestId::class, 'admin.access' => App\Http\Middleware\AdminAccess::class, 'admin.permission' => App\Http\Middleware\AdminPermission::class, 'platform.access' => App\Http\Middleware\PlatformAccess::class, 'owner.access' => App\Http\Middleware\OwnerAccess::class, 'manager.access' => App\Http\Middleware\ManagerAccess::class, 'frontdesk.access' => App\Http\Middleware\FrontDeskAccess::class, 'department.access' => App\Http\Middleware\DepartmentAccess::class, 'hr.access' => App\Http\Middleware\HrAccess::class, 'finance.access' => App\Http\Middleware\FinanceAccess::class, 'engagement.access' => App\Http\Middleware\EngagementAccess::class, 'system.access' => App\Http\Middleware\SystemAccess::class]);
        $middleware->append(App\Http\Middleware\RequestId::class);
        $middleware->redirectGuestsTo(fn (Request $request) =>
            $request->is('api/*') ? null : route('login'));
    })
    // Symfony Console 7.4's lazy command loader bypasses Laravel's overridden
    // add() method. Set the container on resolved Laravel commands explicitly
    // so Artisan commands retain their application context.
    ->registered(function (Application $app): void {
        $app->resolving(\Illuminate\Console\Command::class, function ($command) use ($app): void {
            $command->setLaravel($app);
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request): bool => $request->is('api/*'));
        $exceptions->render(function (\Illuminate\Database\QueryException $exception, Request $request) {
            $previousCode = (string) ($exception->getPrevious()?->getCode() ?? $exception->getCode());
            if (! $request->is('api/*') || ! in_array($previousCode, ['7', '08001', '08003', '08004', '08006', '08007', '08S01'], true)) {
                return null;
            }
            return response()->json(['success' => false, 'message' => 'A required data service is temporarily unavailable.', 'code' => 'DEPENDENCY_UNAVAILABLE', 'errors' => [], 'request_id' => $request->attributes->get('request_id')], 503);
        });
        $exceptions->render(function (\Predis\Connection\ConnectionException $exception, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }
            return response()->json(['success' => false, 'message' => 'A required cache service is temporarily unavailable.', 'code' => 'DEPENDENCY_UNAVAILABLE', 'errors' => [], 'request_id' => $request->attributes->get('request_id')], 503);
        });
    })
    ->create();
