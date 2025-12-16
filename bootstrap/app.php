<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Buraya proje genel middleware konfigürasyonları gelebilir.

        /**
         * CUSTOM MIDDLEWARE ALIASES (Kurye Platform Modülleri)
         */
        $middleware->alias([
            'master.super_admin' => \App\Http\Middleware\EnsureUserIsSuperAdmin::class,
            'tenant.context'     => \App\Http\Middleware\SetCurrentTenantFromRoute::class,
            'tenant.member'      => \App\Http\Middleware\EnsureUserBelongsToTenant::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();