<?php

namespace App\Services;

use App\Events\DeviceLocationUpdated;
use App\Models\AccessPoint;
use App\Models\CurrentLocation;
use App\Models\Device;
use App\Models\LocationHistory;
use App\Models\MqttLog;
use Illuminate\Support\Facades\DB;

class MqttProcessingService
{
    /**
     * Process incoming MQTT payload from an ESP32 device.
     *
     * Expected payload:
     * {
     *   "device_mac": "48:3F:DA:54:DA:D8",
     *   "connected_ap_mac": "0E:80:63:3D:77:22",
     *   "connected_ap_rssi": -64,
     *   "nearby": [{"mac": "...", "rssi": -57}]
     * }
     */
    public function processPayload(string $topic, array $payload): bool
    {
        $deviceMac = $payload['device_mac'] ?? null;
        $apMac = $payload['connected_ap_mac'] ?? null;
        $rssi = $payload['connected_ap_rssi'] ?? null;

        if (!$deviceMac || !$apMac || $rssi === null) {
            return false;
        }

        // The ESP's WiFi MAC is its stable technical identity.
        $device = Device::where('device_mac', strtoupper($deviceMac))->first();
        if (!$device) {
            return false;
        }

        // Find AP by MAC
        $accessPoint = AccessPoint::where('mac_address', strtoupper($apMac))->first();
        if (!$accessPoint) {
            return false;
        }

        // Process nearby APs to find the nearest one (for movement detection)
        $nearbyAps = $payload['nearby'] ?? [];
        $nearestApId = null;
        $nearestRssi = null;

        if (is_array($nearbyAps) && count($nearbyAps) > 0) {
            $macs = array_map(function($ap) { return strtoupper($ap['mac'] ?? ''); }, $nearbyAps);
            $macs = array_filter($macs, fn($mac) => $mac !== strtoupper($apMac) && !empty($mac));

            if (!empty($macs)) {
                $registeredAps = AccessPoint::whereIn('mac_address', $macs)->get()->keyBy('mac_address');
                $bestRssi = -999;
                $bestAp = null;
                
                foreach ($nearbyAps as $nearby) {
                    $mac = strtoupper($nearby['mac'] ?? '');
                    $rssiNearby = $nearby['rssi'] ?? -999;
                    if ($mac !== strtoupper($apMac) && isset($registeredAps[$mac])) {
                        if ($rssiNearby > $bestRssi) {
                            $bestRssi = $rssiNearby;
                            $bestAp = $registeredAps[$mac];
                        }
                    }
                }
                
                if ($bestAp) {
                    $nearestApId = $bestAp->id;
                    $nearestRssi = $bestRssi;
                }
            }
        }

        $mqttLogData = [
            'topic' => $topic,
            'payload' => json_encode($payload),
            'received_at' => now()->format('d/m/Y H:i:s'),
            'device_name' => $device->device_name,
        ];
        $movementData = null;

        DB::transaction(function () use ($topic, $payload, $device, $accessPoint, $rssi, $nearestApId, $nearestRssi, &$movementData) {
            MqttLog::create([
                'device_id' => $device->id, 'topic' => $topic,
                'payload' => $payload, 'received_at' => now(),
            ]);

            $device->update(['last_seen' => now()]);
            $previousApId = CurrentLocation::where('device_id', $device->id)
                ->lockForUpdate()->value('access_point_id');

            CurrentLocation::updateOrCreate(
                ['device_id' => $device->id],
                [
                    'access_point_id' => $accessPoint->id, 
                    'rssi' => $rssi, 
                    'nearest_ap_id' => $nearestApId,
                    'nearest_rssi' => $nearestRssi,
                    'updated_at' => now()
                ]
            );

            if ($previousApId !== $accessPoint->id) {
                LocationHistory::create([
                    'device_id' => $device->id,
                    'from_access_point_id' => $previousApId,
                    'to_access_point_id' => $accessPoint->id,
                    'rssi' => $rssi,
                ]);

                $fromAp = AccessPoint::with('location')->find($previousApId);
                $movementData = [
                    'created_at' => now()->format('d/m/Y H:i:s'),
                    'device_name' => $device->device_name,
                    'category_name' => $device->category?->category_name,
                    'from_ap' => $fromAp?->ap_name,
                    'from_loc' => $fromAp?->location?->location_name,
                    'to_ap' => $accessPoint->ap_name,
                    'to_loc' => $accessPoint->location?->location_name,
                    'rssi' => $rssi,
                ];
            }
        });

        // Broadcast real-time update
        event(new DeviceLocationUpdated($device->fresh(['currentLocation.accessPoint.location', 'currentLocation.nearestAccessPoint.location', 'category']), $mqttLogData, $movementData));
        return true;
    }
}
