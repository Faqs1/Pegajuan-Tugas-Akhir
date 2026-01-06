<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\DosenMiddleware;
use App\Http\Middleware\MahasiswaMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register alias middleware di sini
           $middleware->alias([
               'role' => \App\Http\Middleware\CheckRole::class,
    //           'admin' => \App\Http\Middleware\AdminMiddleware::class,
    //             'dosen' => \App\Http\Middleware\DosenMiddleware::class,
    // 'mahasiswa' => \App\Http\Middleware\MahasiswaMiddleware::class,
        ]);
           $middleware->append(
            CheckRole::class,
            MahasiswaMiddleware::class,
            DosenMiddleware::class
        );

        //  $middleware->group('web', [
        //     \Illuminate\Cookie\Middleware\EncryptCookies::class,
        //     \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        //     \Illuminate\Session\Middleware\StartSession::class,
        //     \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        //     \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        //     \Illuminate\Routing\Middleware\SubstituteBindings::class,
        //     \App\Http\Middleware\ShareNotifications::class, // TAMBAHKAN DI SINI
        // ]);
          // Middleware alias

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
