<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Modules\Main\Enums\HTTPErrorCodeEnum;
use Modules\Main\Http\Middleware\UserAuthMiddleware;
use Modules\Main\Traits\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Auth\AuthenticationException;



return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../modules/Main/routes/web.php',
        commands: __DIR__ . '/../modules/Main/routes/console.php',
        api: __DIR__ . '/../modules/Main/routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => UserAuthMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $handler) {
        $handler->render(fn(\Exception $e) => match (true) {
            $e instanceof ValidationException => Response::error(
                code: HTTPErrorCodeEnum::UNPROCESSABLE_ENTITY,
                errors: $e->errors(),
                shouldThrow: false
            ),
            $e instanceof AuthenticationException => Response::error(
                code: HTTPErrorCodeEnum::UNAUTHORIZED,
                shouldThrow: false
            ),
            $e instanceof HttpException => Response::error(
                code: $e->getStatusCode(),
                shouldThrow: false
            ),
            default => $e
        });
    })->create()
    ->useAppPath(__DIR__ . '/../modules/Main/app')
    ->useConfigPath(__DIR__ . '/../modules/Main/config')
    ->useDatabasePath(__DIR__ . '/../modules/Main/database')
    ->useLangPath(__DIR__ . '/../modules/Main/resources/lang');
