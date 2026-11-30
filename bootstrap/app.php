<?php

use App\Http\Middleware\EnsureAdministrator;
use App\Http\Middleware\EnsureHotelStaff;
use App\Http\Middleware\EnsureMasterAdministrator;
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
            'hotel.staff' => EnsureHotelStaff::class,
            'hotel.admin' => EnsureAdministrator::class,
            'hotel.master' => EnsureMasterAdministrator::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
