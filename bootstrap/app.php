<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\JsonApiFilterMeta;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jsonapi.filter.meta' => JsonApiFilterMeta::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport(
            \LaravelJsonApi\Core\Exceptions\JsonApiException::class,
        );
        $exceptions->render(
            \LaravelJsonApi\Exceptions\ExceptionParser::renderer(),
        );

        // Return JSON:API formatted response for authentication exceptions on API/OAuth routes
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->is('api/*') || $request->is('oauth/*')) {
                return response()->json([
                    'jsonapi' => [
                        'version' => '1.0',
                    ],
                    'errors' => [
                        [
                            'detail' => 'Unauthenticated.',
                            'status' => '401',
                            'title' => 'Unauthorized',
                        ],
                    ],
                ], 401);
            }
        });
    })->create();
