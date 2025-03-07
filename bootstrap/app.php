<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../modules/Main/routes/web.php',
        commands: __DIR__ . '/../modules/Main/routes/console.php',
        api: __DIR__ . '/../modules/Main/routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create()
    ->useAppPath(__DIR__ . '/../modules/Main/app')
    ->useConfigPath(__DIR__ . '/../modules/Main/config')
    ->useDatabasePath(__DIR__ . '/../modules/Main/database')
    ->useLangPath(__DIR__ . '/../modules/Main/resources/lang');
