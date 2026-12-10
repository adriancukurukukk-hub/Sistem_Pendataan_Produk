<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Login/daftar: tampilkan pesan di form, bukan halaman error 429 atau 419.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $status = $e->getStatusCode();

            if (! $request->isMethod('post') || ! $request->is('login', 'register') || ! in_array($status, [419, 429], true)) {
                return null;
            }

            $message = $status === 429
                ? 'Terlalu banyak percobaan. Tunggu sekitar 1 menit lalu coba lagi.'
                : 'Sesi halaman sudah kedaluwarsa. Silakan kirim ulang.';

            return redirect()->route($request->is('login') ? 'login' : 'register')
                ->withInput($request->only('name', 'email'))
                ->withErrors(['email' => $message]);
        });
    })->create();
