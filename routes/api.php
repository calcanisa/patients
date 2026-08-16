<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\BodySystemController;
use App\Http\Controllers\Api\ConditionController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\EncounterController;
use App\Http\Controllers\Api\FamilyMemberController;
use App\Http\Controllers\Api\MedicationController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PhysicalMeasurementController;
use App\Http\Controllers\Api\ProcedureController;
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
    Route::apiResource('addresses', AddressController::class);
    Route::apiResource('physical-measurements', PhysicalMeasurementController::class);
    Route::apiResource('family-members', FamilyMemberController::class);
    Route::apiResource('doctors', DoctorController::class);
    Route::apiResource('medications', MedicationController::class);
    Route::apiResource('procedures', ProcedureController::class);
    Route::apiResource('encounters', EncounterController::class);
});
