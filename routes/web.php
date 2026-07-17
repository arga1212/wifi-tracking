<?php

use App\Http\Controllers\AccessPointController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('guest')->name('login.store');

Route::middleware('auth')->group(function () {
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Dashboard API endpoints
Route::get('/api/stats', [DashboardController::class, 'stats'])->name('api.stats');
Route::get('/api/movement-chart', [DashboardController::class, 'movementChart'])->name('api.movement-chart');

// Monitoring (Real-time)
Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
Route::get('/api/monitoring/data', [MonitoringController::class, 'data'])->name('api.monitoring.data');

// CRUD Resources
Route::resource('devices', DeviceController::class);
Route::resource('locations', LocationController::class);
Route::resource('access-points', AccessPointController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->except(['show']);

// History
Route::get('/history/movements', [HistoryController::class, 'movements'])->name('history.movements');
Route::get('/history/movements/export', [HistoryController::class, 'exportMovements'])->name('history.movements.export');
Route::get('/history/mqtt-logs', [HistoryController::class, 'mqttLogs'])->name('history.mqtt-logs');

// Settings
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile.show');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
