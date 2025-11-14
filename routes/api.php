<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\MedicalRecordController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('calls', CallController::class);
    Route::apiResource('animals', AnimalController::class);
    Route::get('animals/{animal}/medical-records', [MedicalRecordController::class, 'index']);
    Route::post('animals/{animal}/medical-records', [MedicalRecordController::class, 'store']);
});