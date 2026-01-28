<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NutritionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
});

// Защищённые роуты
Route::middleware('auth:api')->group(function () {
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::get('me', [AuthController::class, 'me']);
    Route::get('nutrition/today', [NutritionController::class, 'today']);
    Route::post('nutrition/intake', [NutritionController::class, 'store']);
});
