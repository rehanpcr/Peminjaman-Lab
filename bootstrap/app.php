<?php

use App\Http\Middleware\AccountSecurity;
use App\Http\Middleware\ConfirmedAdmin;
use App\Http\Middleware\SecurityHeaders;
use App\Services\AuditLogService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        $middleware->web(append: [AccountSecurity::class]);
        $middleware->alias(['confirmed.admin' => ConfirmedAdmin::class]);
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['code', 'recovery_code', 'token']);
        $exceptions->report(function (Throwable $error) {
            Log::error('Application exception', ['type' => $error::class]);
        })->stop();
        $exceptions->render(function (Throwable $error, Request $request) {
            if ($error instanceof AuthorizationException
                || ($error instanceof HttpExceptionInterface && $error->getStatusCode() === 403 && $request->user())) {
                rescue(fn () => app(AuditLogService::class)->record('access.denied', $request->user()), report: false);
            }
        });
    })->create();
