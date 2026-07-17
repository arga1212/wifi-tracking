<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\LocationHistory;
use App\Models\MqttLog;
use App\Models\Setting;

// Clean old data based on retention setting
Schedule::call(function () {
    $days = (int) Setting::get('data_retention_days', 90);
    $threshold = now()->subDays($days);

    MqttLog::where('received_at', '<', $threshold)->delete();
    LocationHistory::where('created_at', '<', $threshold)->delete();
})->daily();
