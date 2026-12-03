<?php

// ═══════════════════════════════════════════════════════════════
//  Registrasi Middleware Alias - bootstrap/app.php (Laravel 11)
// ═══════════════════════════════════════════════════════════════
//
//  Tambahkan kode berikut ke file bootstrap/app.php proyek Laravel 11 Anda.
//  Jika menggunakan Laravel 10, registrasikan di app/Http/Kernel.php.
//

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
    ->withMiddleware(function (Middleware $middleware) {
        // ─── Middleware Aliases ──────────────────────────────
        $middleware->alias([
            'role'   => \App\Http\Middleware\RoleMiddleware::class,
            'staf'   => \App\Http\Middleware\EnsureStafRole::class,
            'active' => \App\Http\Middleware\EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

