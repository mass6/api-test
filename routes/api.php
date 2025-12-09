<?php

use App\Http\Controllers\Api\ExampleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\CheckToken;

Route::middleware([CheckToken::class, 'throttle:60,1'])->group(function () {
    // Example protected API endpoints
    Route::get('/examples', [ExampleController::class, 'index']);
    Route::get('/examples/{id}', [ExampleController::class, 'show']);

    // User resource endpoints
    Route::apiResource('users', UserController::class);
});
