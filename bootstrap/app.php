<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\AuthGates;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // RouteServiceProvider registers the existing web and API routes.
    ->withCommands([__DIR__.'/../routes/console.php'])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => Authenticate::class,
            'auth.gates' => AuthGates::class,
            'guest' => RedirectIfAuthenticated::class,
        ]);

        $middleware->web(append: [SetLocale::class]);
        $middleware->throttleApi('api');
    })
    ->withExceptions()
    ->create();
