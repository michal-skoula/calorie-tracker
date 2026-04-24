<?php

use App\Http\Controllers\Api\DaySummaryController;
use App\Http\Controllers\Api\MealController;
use App\Http\Controllers\Api\WorkoutController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/meals', [MealController::class, 'store']);
    Route::get('/meals/{meal}', [MealController::class, 'show']);
    Route::delete('/meals/{meal}', [MealController::class, 'destroy']);

    Route::post('/workouts', [WorkoutController::class, 'store']);
    Route::delete('/workouts/{workout}', [WorkoutController::class, 'destroy']);

    Route::get('/days/{date}', [DaySummaryController::class, 'show']);
});
