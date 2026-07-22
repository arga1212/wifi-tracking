<?php

namespace App\Events;

use App\Models\Device;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceLocationUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Device $device,
        public ?array $mqttLog = null,
        public ?array $movement = null
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('devices'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->device->id,
            'device_code' => $this->device->device_code,
            'device_name' => $this->device->device_name,
            'category' => $this->device->category?->category_name,
            'is_online' => $this->device->is_online,
            'rssi' => $this->device->currentLocation?->rssi,
            'access_point' => $this->device->currentLocation?->accessPoint?->ap_name,
            'location' => $this->device->currentLocation?->accessPoint?->location?->location_name,
            'building' => $this->device->currentLocation?->accessPoint?->location?->building,
            'nearest_ap' => $this->device->currentLocation?->nearestAccessPoint?->ap_name,
            'nearest_location' => $this->device->currentLocation?->nearestAccessPoint?->location?->location_name,
            'last_seen' => $this->device->last_seen?->toISOString(),
            'mqtt_log' => $this->mqttLog,
            'movement' => $this->movement,
        ];
    }
}
