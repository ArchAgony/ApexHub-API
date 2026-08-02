<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\ComponentsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RacesController;
use App\Http\Controllers\ResultsController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:sanctum');
});
Route::get('/', [DashboardController::class, 'index']);
Route::apiResource('cars', CarsController::class);
Route::apiResource('races', RacesController::class);
Route::apiResource('components', ComponentsController::class);
Route::apiResource('results', ResultsController::class);
