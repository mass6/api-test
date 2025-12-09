<?php

use App\Http\Controllers\Api\ExampleController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\CheckToken;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;

// Legacy API endpoints (non-JSON:API format)
Route::middleware([CheckToken::class, 'throttle:60,1'])->group(function () {
    Route::get('/examples', [ExampleController::class, 'index']);
    Route::get('/examples/{id}', [ExampleController::class, 'show']);
});

// JSON:API v1 endpoints
JsonApiRoute::server('v1')
    ->prefix('v1')
    ->middleware(CheckToken::class, 'throttle:60,1')
    ->resources(function ($server) {
        $server->resource('users', JsonApiController::class);
    });
