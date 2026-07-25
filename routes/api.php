<?php

use App\Http\Controllers\CarsController;
use App\Http\Controllers\ComponentsController;
use App\Http\Controllers\RacesController;
use App\Http\Controllers\ResultsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('cars', CarsController::class);
Route::apiResource('races', RacesController::class);
Route::apiResource('components', ComponentsController::class);
Route::apiResource('results', ResultsController::class);