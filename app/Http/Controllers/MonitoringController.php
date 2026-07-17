<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Device;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $query = Device::with(['category', 'currentLocation.accessPoint.location']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('device_name', 'like', "%{$search}%")
                  ->orWhere('device_code', 'like', "%{$search}%")
                  ->orWhere('device_mac', 'like', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->where('category_id', $category);
        }

        if ($location = $request->get('location')) {
            $query->whereHas('currentLocation.accessPoint.location', function ($q) use ($location) {
                $q->where('locations.id', $location);
            });
        }

        if ($status = $request->get('status')) {
            if ($status === 'online') {
                $query->whereNotNull('last_seen')
                    ->where('last_seen', '>=', now()->subSeconds(
                        (int) \App\Models\Setting::get('online_interval', 15)
                    ));
            } elseif ($status === 'offline') {
                $query->where(function ($q) {
                    $q->whereNull('last_seen')
                      ->orWhere('last_seen', '<', now()->subSeconds(
                          (int) \App\Models\Setting::get('online_interval', 15)
                      ));
                });
            }
        }

        if ($rssi = $request->get('rssi')) {
            $query->whereHas('currentLocation', function ($query) use ($rssi) {
                match ($rssi) {
                    'good' => $query->where('rssi', '>=', -55),
                    'fair' => $query->whereBetween('rssi', [-70, -56]),
                    'weak' => $query->where('rssi', '<', -70),
                    default => null,
                };
            });
        }

        $devices = $query->orderByDesc('last_seen')->paginate(12);
        $categories = Category::all();
        $locations = Location::all();

        return view('monitoring.index', compact('devices', 'categories', 'locations'));
    }

    public function data(): JsonResponse
    {
        $devices = Device::with(['category', 'currentLocation.accessPoint.location'])
            ->orderByDesc('last_seen')
            ->get()
            ->map(fn($device) => [
                'id' => $device->id,
                'device_code' => $device->device_code,
                'device_name' => $device->device_name,
                'category' => $device->category?->category_name,
                'is_online' => $device->is_online,
                'rssi' => $device->currentLocation?->rssi,
                'access_point' => $device->currentLocation?->accessPoint?->ap_name,
                'location' => $device->currentLocation?->accessPoint?->location?->location_name,
                'building' => $device->currentLocation?->accessPoint?->location?->building,
                'last_seen' => $device->last_seen?->toISOString(),
            ]);

        return response()->json($devices);
    }
}
