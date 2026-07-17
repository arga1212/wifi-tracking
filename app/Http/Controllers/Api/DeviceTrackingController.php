<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MqttProcessingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceTrackingController extends Controller
{
    public function __construct(
        private MqttProcessingService $mqttService
    ) {}

    /**
     * Receive tracking data from ESP32 device via HTTP.
     * Alternative to MQTT for environments without MQTT broker.
     *
     * POST /api/track
     * {
     *   "device_mac": "48:3F:DA:54:DA:D8",
     *   "connected_ap_mac": "0E:80:63:3D:77:22",
     *   "connected_ap_rssi": -64,
     *   "nearby": [{"mac": "0E:80:63:3D:77:22", "rssi": -57}]
     * }
     */
    public function track(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'connected_ap_mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'connected_ap_rssi' => 'required|integer|min:-100|max:0',
            'nearby' => 'nullable|array|max:30',
            'nearby.*.mac' => ['required_with:nearby', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'nearby.*.rssi' => 'required_with:nearby|integer|min:-100|max:0',
        ]);

        if (!$this->mqttService->processPayload('api/track', $validated)) {
            return response()->json(['message' => 'Device atau Access Point tidak terdaftar'], 422);
        }

        return response()->json(['status' => 'ok', 'message' => 'Location updated']);
    }

    /**
     * Receive batch tracking data.
     *
     * POST /api/track/batch
     * { "readings": [ { "device_mac": "...", "connected_ap_mac": "...", "connected_ap_rssi": -55 }, ... ] }
     */
    public function batchTrack(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'readings' => 'required|array|min:1|max:50',
            'readings.*.device_mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'readings.*.connected_ap_mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'readings.*.connected_ap_rssi' => 'required|integer|min:-100|max:0',
            'readings.*.nearby' => 'nullable|array|max:30',
            'readings.*.nearby.*.mac' => ['required_with:readings.*.nearby', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'readings.*.nearby.*.rssi' => 'required_with:readings.*.nearby|integer|min:-100|max:0',
        ]);

        $processed = 0;
        foreach ($validated['readings'] as $reading) {
            $processed += (int) $this->mqttService->processPayload('api/track/batch', $reading);
        }

        return response()->json(['status' => 'ok', 'processed' => $processed]);
    }

    /**
     * Get device status.
     */
    public function status(string $deviceCode): JsonResponse
    {
        $device = \App\Models\Device::with(['category', 'currentLocation.accessPoint.location'])
            ->where('device_code', $deviceCode)
            ->first();

        if (!$device) {
            return response()->json(['error' => 'Device not found'], 404);
        }

        return response()->json([
            'device_code' => $device->device_code,
            'device_name' => $device->device_name,
            'category' => $device->category?->category_name,
            'status' => $device->status,
            'is_online' => $device->is_online,
            'rssi' => $device->currentLocation?->rssi,
            'location' => $device->currentLocation?->accessPoint?->location?->location_name,
            'building' => $device->currentLocation?->accessPoint?->location?->building,
            'last_seen' => $device->last_seen?->toISOString(),
        ]);
    }
}
