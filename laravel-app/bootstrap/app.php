<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'check.session.timeout' => \App\Http\Middleware\CheckSessionTimeout::class,
            'security.header' => \App\Http\Middleware\SecurityHeaders::class,
            'validate.input' => \App\Http\Middleware\ValidateInput::class,
            'audit.log' => \App\Http\Middleware\AuditLog::class,
            'role' => \App\Http\Middleware\CheckRole::class,
            'detect.attacks' => \App\Http\Middleware\DetectAttackPatterns::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
