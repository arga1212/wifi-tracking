<?php

namespace App\Console\Commands;

use App\Models\LocationHistory;
use App\Models\MqttLog;
use App\Models\Setting;
use Illuminate\Console\Command;

class PruneTrackingDataCommand extends Command
{
    protected $signature = 'tracking:prune {--days= : Override retention days}';
    protected $description = 'Delete MQTT logs and location history older than the retention period';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: Setting::get('data_retention_days', 90));
        $threshold = now()->subDays($days);

        $histories = LocationHistory::where('created_at', '<', $threshold)->delete();
        $logs = MqttLog::where('received_at', '<', $threshold)->delete();

        $this->info("Deleted {$histories} history records and {$logs} MQTT logs older than {$days} days.");

        return self::SUCCESS;
    }
}
