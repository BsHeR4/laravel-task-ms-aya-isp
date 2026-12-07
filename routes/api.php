<?php

use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\Api\V1\TaskController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Public Identity Routes
    |--------------------------------------------------------------------------
    */

    // Account Creation
    Route::post('register', [AuthController::class, 'register']);

    // Secure Login with Throttle Protection
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,5');

    /*
    |--------------------------------------------------------------------------
    | Protected Security & Management Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware(['auth:sanctum'])->group(function () {

        // Session Termination
        Route::post('logout', [AuthController::class, 'logout']);

        /** * Task Management:
         * Handles task CRUD operations, filtering, ownership scoping, and cache invalidation.
         */
        Route::apiResource('tasks', TaskController::class);
    });
});
