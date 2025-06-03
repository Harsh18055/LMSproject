<?php

use App\Http\Middleware\AdminAuth;
use Illuminate\Foundation\Application;
use App\Http\Middleware\CheckMaintenance;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin.auth' => AdminAuth::class,            'prevent-back' => PreventBackHistory::class,
             'check.maintenance' => CheckMaintenance::class,
        ]);

        $middleware->group('web', [
    CheckMaintenance::class, // ⬅️ Add this line
     EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
