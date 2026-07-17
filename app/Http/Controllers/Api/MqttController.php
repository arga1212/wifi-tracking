<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MqttProcessingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MqttController extends Controller
{
    public function __construct(
        private MqttProcessingService $mqttService
    ) {}

    /**
     * Receive MQTT payload from webhook bridge.
     *
     * Expected payload:
     * {
     *   "device_mac": "48:3F:DA:54:DA:D8",
     *   "connected_ap_mac": "0E:80:63:3D:77:22",
     *   "connected_ap_rssi": -64,
     *   "nearby": [{"mac": "0E:80:63:3D:77:22", "rssi": -57}]
     * }
     */
    public function receive(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'connected_ap_mac' => ['required', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'connected_ap_rssi' => 'required|integer|min:-100|max:0',
            'nearby' => 'nullable|array|max:30',
            'nearby.*.mac' => ['required_with:nearby', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/'],
            'nearby.*.rssi' => 'required_with:nearby|integer|min:-100|max:0',
        ]);

        $topic = $request->header('X-MQTT-Topic', 'tracker/device');

        if (!$this->mqttService->processPayload($topic, $validated)) {
            return response()->json(['message' => 'Device atau Access Point tidak terdaftar'], 422);
        }

        return response()->json(['status' => 'ok']);
    }
}
