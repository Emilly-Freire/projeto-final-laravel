<?php

use App\Http\Controllers\Api\CampusLocationController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [SessionController::class, 'login']);
    Route::post('/register', [SessionController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [SessionController::class, 'show']);
        Route::post('/logout', [SessionController::class, 'destroy']);
        Route::get('/items', [ItemController::class, 'index']);
        Route::get('/types', [ItemController::class, 'types']);
        Route::get('/campus/location', CampusLocationController::class);

        Route::middleware(EnsureUserIsAdmin::class)->group(function () {
            Route::post('/items', [ItemController::class, 'store']);
            Route::put('/items/{item}', [ItemController::class, 'update']);
            Route::delete('/items/{item}', [ItemController::class, 'destroy']);
        });
    });
});
