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
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Middleware Alias
        |--------------------------------------------------------------------------
        */

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'masyarakat' => \App\Http\Middleware\MiddlewareMasyarakat::class,
            'status.masyarakat' => \App\Http\Middleware\StatusMasyarakatMiddleware::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Redirect Guest Berdasarkan Area Aplikasi
        |--------------------------------------------------------------------------
        */

        $middleware->redirectGuestsTo(function ($request) {

            // Area Masyarakat
            if (
                $request->is('masyarakat') ||
                $request->is('masyarakat/*') ||
                $request->is('dashboardmasyarakat') ||
                $request->is('profilmasyarakat*') ||
                $request->is('konsultasi*') ||
                $request->is('janji-temu*') ||
                $request->is('verifikasi-identitas*') ||
                $request->is('notifikasi*') ||
                $request->is('testimoni*') ||
                $request->is('chatbot*')
            ) {
                return route('login.masyarakat');
            }

            // Area Admin dan Petugas
            return route('login.user');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
