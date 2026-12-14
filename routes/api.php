<?php

use App\Http\Controllers\Api\AppController;
use App\Http\Controllers\Api\EspController;
use Illuminate\Support\Facades\Route;

// ---- Aplikasi Android ----
Route::get('/device', [AppController::class, 'device_status']);
Route::post('/feed', [AppController::class, 'feed']);
Route::get('/schedules', [AppController::class, 'schedules']);
Route::post('/schedules', [AppController::class, 'storeSchedule']);
Route::put('/schedules/{schedule}', [AppController::class, 'updateSchedule']);
Route::delete('/schedules/{schedule}', [AppController::class, 'destroySchedule']);
Route::get('/logs', [AppController::class, 'logs']);

// ---- ESP32 ----
Route::get('/esp/command', [EspController::class, 'command']);
Route::post('/esp/result', [EspController::class, 'result']);
