<?php

use App\Http\Controllers\Api\V1\Admin\AuthController;
use App\Http\Controllers\Api\V1\SettingsController;
use Illuminate\Support\Facades\Route;

/*
| All endpoints live under /api/v1 (see docs: GMA Consulting website architecture).
| Public endpoints take ?lang=fr|en and return published items only.
| Admin endpoints need a Sanctum token.
*/

Route::prefix('v1')->group(function () {
    // ---- Public -------------------------------------------------------
    Route::middleware('locale.query')->group(function () {
        Route::get('settings', [SettingsController::class, 'show']);
        // TODO: /home, /services, /projects, /project-categories,
        // /product-categories, /team, /news, POST /quote-requests, POST /contact
    });

    // ---- Admin --------------------------------------------------------
    Route::prefix('admin')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
            // TODO: dashboard, CRUD resources, reorder, uploads, quote-requests, settings
        });
    });
});
