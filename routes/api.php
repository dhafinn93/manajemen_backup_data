<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/backups/stats', [BackupController::class, 'index']);
    Route::get('/backups/history', [BackupController::class, 'history']);
    Route::post('/backups/run', [BackupController::class, 'triggerBackup']); // Sesuaikan nama fungsi
   // Route::put('/backups/{id}', [BackupController::class, 'update']);
    Route::delete('/backups/{id}', [BackupController::class, 'destroy']);
});