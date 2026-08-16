<?php

use App\Http\Controllers\Api\BodySystemController;
use App\Http\Controllers\Api\ConditionController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('patients', PatientController::class);
    Route::apiResource('body-systems', BodySystemController::class)->only(['index', 'show']);
    Route::apiResource('conditions', ConditionController::class);
});
