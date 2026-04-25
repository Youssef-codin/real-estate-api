<?php

use App\Exceptions\AppException;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Responses\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AppException $e) {
            return ApiResponse::error(
                $e->getMessage(),
                $e->getStatus(),
                $e->getErrors()
            );
        });

        $exceptions->render(function (ValidationException $e) {
            return ApiResponse::error('Validation failed', 422, $e->errors());
        });

        $exceptions->render(function (AuthenticationException $_) {
            return ApiResponse::error('Unauthenticated', 401);
        });

        $exceptions->render(function (Throwable $e) {
            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Server error',
                500
            );
        });
    })->create();
