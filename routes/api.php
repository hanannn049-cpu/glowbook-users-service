<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BeauticianController;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');
Route::get('/health', function () {
    return response()->json([
        'service' => 'users-service',
        'status' => 'online'
    ]);
});
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout',
        [AuthController::class, 'logout']
    );

    Route::middleware('active')->group(function () {

        Route::get('/me',
            [AuthController::class, 'me']
        );

        Route::get('/beauticians',
            [BeauticianController::class, 'index']
        );

        Route::get('/beauticians/{id}',
            [BeauticianController::class, 'show']
        );

        Route::get('/beauticians/{id}/working-hours',
            [BeauticianController::class, 'workingHours']
        );

    });

});