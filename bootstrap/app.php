<?php

use App\Http\Middleware\HasPerusahaanKonteks;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'perusahaan.konteks' => HasPerusahaanKonteks::class,
<<<<<<< HEAD
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
=======
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
