<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SportEquipmentController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/sport-equipments', [SportEquipmentController::class, 'store']);
    Route::put('/sport-equipments/{sport_equipment}', [SportEquipmentController::class, 'update']);
    Route::patch('/sport-equipments/{sport_equipment}', [SportEquipmentController::class, 'update']);
    Route::delete('/sport-equipments/{sport_equipment}', [SportEquipmentController::class, 'destroy']);
});

Route::get('/sport-equipments', [SportEquipmentController::class, 'index']);
Route::get('/sport-equipments/{sport_equipment}', [SportEquipmentController::class, 'show']);
