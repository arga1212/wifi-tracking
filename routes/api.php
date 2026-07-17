<?php

use App\Http\Controllers\Api\DeviceTrackingController;
use App\Http\Controllers\Api\MqttController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Endpoint for ESP32 devices to report their location (no auth for simplicity)
Route::post('/track', [DeviceTrackingController::class, 'track']);
Route::post('/track/batch', [DeviceTrackingController::class, 'batchTrack']);
Route::get('/device/{deviceCode}/status', [DeviceTrackingController::class, 'status']);
Route::post('/mqtt/receive', [MqttController::class, 'receive']);
