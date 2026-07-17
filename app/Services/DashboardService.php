<?php

namespace App\Services;

use App\Models\CurrentLocation;
use App\Models\Device;
use App\Models\LocationHistory;
use App\Models\MqttLog;
use App\Models\Setting;
use Illuminate\Support\Carbon;

class DashboardService
{
    public function getStats(): array
    {
        $onlineInterval = (int) Setting::get('online_interval', 15);
        $threshold = now()->subSeconds($onlineInterval);

        $totalDevices = Device::count();
        $onlineDevices = Device::where('last_seen', '>=', $threshold)->count();
        $offlineDevices = $totalDevices - $onlineDevices;

        $totalBuildings = \App\Models\Location::distinct('building')->count('building');
        $totalLocations = \App\Models\Location::count();
        $totalAccessPoints = \App\Models\AccessPoint::count();

        $todayMovements = LocationHistory::whereDate('created_at', today())->count();

        $lastMqttUpdate = MqttLog::orderByDesc('received_at')->value('received_at');

        return [
            'total_devices' => $totalDevices,
            'online_devices' => $onlineDevices,
            'offline_devices' => $offlineDevices,
            'total_buildings' => $totalBuildings,
            'total_locations' => $totalLocations,
            'total_access_points' => $totalAccessPoints,
            'today_movements' => $todayMovements,
            'last_mqtt_update' => $lastMqttUpdate,
        ];
    }

    public function getRealtimeDevices(): \Illuminate\Database\Eloquent\Collection
    {
        return Device::with(['category', 'currentLocation.accessPoint.location'])
            ->whereHas('currentLocation')
            ->orderByDesc('last_seen')
            ->get();
    }

    public function getLatestUpdatedDevices(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Device::with(['category', 'currentLocation.accessPoint.location'])
            ->whereHas('currentLocation')
            ->orderByDesc('last_seen')
            ->limit($limit)
            ->get();
    }

    public function getMovementChart(string $period = 'daily'): array
    {
        $query = LocationHistory::query();

        switch ($period) {
            case 'weekly':
                $query->where('created_at', '>=', now()->subWeeks(12));
                $data = $query->selectRaw('YEARWEEK(created_at) as period, COUNT(*) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();
                break;
            case 'monthly':
                $query->where('created_at', '>=', now()->subMonths(12));
                $data = $query->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as period, COUNT(*) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();
                break;
            default: // daily
                $query->where('created_at', '>=', now()->subDays(30));
                $data = $query->selectRaw('DATE(created_at) as period, COUNT(*) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();
        }

        return [
            'labels' => $data->pluck('period')->toArray(),
            'data' => $data->pluck('total')->toArray(),
        ];
    }

    public function getTopLocations(int $limit = 10): \Illuminate\Support\Collection
    {
        return \App\Models\Location::withCount(['accessPoints' => function ($query) {
            $query->whereHas('currentLocations');
        }])
            ->orderByDesc('access_points_count')
            ->limit($limit)
            ->get()
            ->map(function ($location) {
                $deviceCount = CurrentLocation::whereIn(
                    'access_point_id',
                    $location->accessPoints->pluck('id')
                )->count();

                return [
                    'name' => $location->location_name,
                    'building' => $location->building,
                    'device_count' => $deviceCount,
                ];
            });
    }
}
