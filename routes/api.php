<?php

use App\Http\Controllers\Api\ExampleController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\CheckToken;
use LaravelJsonApi\Core\Responses\MetaResponse;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;

// Inbound webhooks — open endpoint, HMAC signature validation to be added later.
// {customerName} accepts any string (no slashes); it is sanitized in the controller.
Route::post('/webhooks/{customerName}/inbound', [WebhookController::class, 'store'])
    ->middleware('throttle:120,1');

// Legacy API endpoints (non-JSON:API format)
Route::middleware([CheckToken::class, 'throttle:60,1'])->group(function () {
    Route::get('/examples', [ExampleController::class, 'index']);
    Route::get('/examples/{id}', [ExampleController::class, 'show']);
});

Route::middleware([CheckToken::class, 'throttle:60,1', 'jsonapi.filter.meta'])->group(function () {
    /**
     * Check API status
     *
     * Returns the current status of the API including version and timestamp.
     *
     * @group Status
     * @authenticated
     *
     * @response 200 {"message": "JSON:API is working", "version": "1.0.0", "timestamp": "2024-01-15 10:30:00", "uptime": "1 second ago"}
     */
    Route::get('/v1/status', function () {
        return new MetaResponse([
            'info' => 'JSON API',
            'version' => '1.0.0',
            'timestamp' => now(),
        ])->withServer('v1')->withLinks([
            'self' => url('/v1/status'),
        ]);
    })->name('api.v1.status');


    JsonApiRoute::server('v1')
        ->prefix('v1')
        ->resources(function ($server) {
            // Define your JSON:API resources here
            $server->resource('companies', JsonApiController::class);
            $server->resource('users', JsonApiController::class);
        });
});
