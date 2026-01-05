<?php

use Illuminate\Support\Facades\Route;
use Sharey1332\ApiToolkit\Http\Controllers\AuthController;

if (config('api-toolkit.routes.enabled', true)) {
    Route::group([
        'prefix' => config('api-toolkit.routes.prefix', 'api/auth'),
        'middleware' => config('api-toolkit.routes.middleware', ['api']),
    ], function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
}
