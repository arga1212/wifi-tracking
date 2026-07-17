<?php

namespace App\Http\Controllers;

use App\Models\CurrentLocation;
use App\Models\Device;
use App\Models\Location;
use App\Models\LocationHistory;
use App\Models\MqttLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->getStats();
        $topLocations = $this->getTopLocations();
        $latestDevices = Device::with(['category', 'currentLocation.accessPoint.location'])
            ->orderByDesc('last_seen')
            ->take(10)
            ->get();

        $dailyMovements = $this->getDailyMovements();
        $movementChart = [
            'labels' => array_column($dailyMovements, 'label'),
            'data' => array_column($dailyMovements, 'count'),
        ];

        return view('dashboard.index', compact('stats', 'topLocations', 'latestDevices', 'movementChart'));
    }

    public function stats(): JsonResponse
    {
        return response()->json($this->getStats());
    }

    public function movementChart(Request $request): JsonResponse
    {
        $period = $request->get('period', 'daily');

        $data = match ($period) {
            'weekly' => $this->getWeeklyMovements(),
            'monthly' => $this->getMonthlyMovements(),
            default => $this->getDailyMovements(),
        };

        return response()->json($data);
    }

    private function getStats(): array
    {
        $devices = Device::all();
        $onlineCount = $devices->filter(fn($d) => $d->is_online)->count();

        return [
            'total_devices' => $devices->count(),
            'online_devices' => $onlineCount,
            'offline_devices' => $devices->count() - $onlineCount,
            'total_access_points' => \App\Models\AccessPoint::count(),
            'total_locations' => Location::count(),
            'total_buildings' => Location::distinct('building')->count('building'),
            'today_movements' => LocationHistory::whereDate('created_at', today())->count(),
            'last_mqtt_update' => MqttLog::latest('received_at')->value('received_at'),
        ];
    }

    private function getTopLocations(): array
    {
        return Location::withCount(['accessPoints as device_count' => function ($query) {
            $query->whereHas('currentLocations');
        }])
        ->orderByDesc('device_count')
        ->take(5)
        ->get()
        ->map(fn($loc) => [
            'name' => $loc->location_name,
            'building' => $loc->building,
            'device_count' => $loc->device_count,
        ])
        ->toArray();
    }

    private function getDailyMovements(): array
    {
        $days = 30;
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $data[] = [
                'label' => $date->format('d/m'),
                'count' => LocationHistory::whereDate('created_at', $date)->count(),
            ];
        }

        return $data;
    }

    private function getWeeklyMovements(): array
    {
        $weeks = 12;
        $data = [];

        for ($i = $weeks - 1; $i >= 0; $i--) {
            $start = Carbon::now()->subWeeks($i)->startOfWeek();
            $end = Carbon::now()->subWeeks($i)->endOfWeek();
            $data[] = [
                'label' => 'W' . $start->weekOfYear,
                'count' => LocationHistory::whereBetween('created_at', [$start, $end])->count(),
            ];
        }

        return $data;
    }

    private function getMonthlyMovements(): array
    {
        $months = 12;
        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $data[] = [
                'label' => $date->format('M Y'),
                'count' => LocationHistory::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)->count(),
            ];
        }

        return $data;
    }
}
