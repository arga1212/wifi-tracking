<?php

namespace Database\Seeders;

use App\Models\AccessPoint;
use App\Models\Category;
use App\Models\CurrentLocation;
use App\Models\Device;
use App\Models\Location;
use App\Models\LocationHistory;
use App\Models\MqttLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@assettrack.test'], [
            'name' => 'Administrator', 'password' => Hash::make('password'),
        ]);

        foreach ([
            'online_interval' => 15,
            'mqtt_host' => config('mqtt.host'),
            'mqtt_port' => config('mqtt.port'),
            'mqtt_username' => config('mqtt.username'),
            'mqtt_password' => config('mqtt.password'),
            'mqtt_topic' => 'tracker/device',
            'mqtt_connection_status' => 'disconnected',
            'data_retention_days' => 90,
        ] as $key => $value) {
            Setting::set($key, $value);
        }

        $categoryNames = ['Laptop', 'Tablet', 'Projector', 'Router', 'Printer', 'Scanner', 'Medical Device', 'Tool Kit', 'Display', 'IoT Sensor'];
        foreach ($categoryNames as $name) {
            Category::firstOrCreate(['category_name' => $name], ['description' => "Kategori aset {$name}"]);
        }

        // 5 gedung, 20 lokasi, dan 40 access point.
        for ($building = 1; $building <= 5; $building++) {
            for ($room = 1; $room <= 4; $room++) {
                $location = Location::firstOrCreate(
                    ['location_name' => "Area {$room}", 'building' => "Gedung {$building}"],
                    ['floor' => (string) $room, 'description' => "Area {$room} Gedung {$building}"]
                );
                for ($ap = 1; $ap <= 2; $ap++) {
                    $mac = sprintf('02:%02X:%02X:%02X:%02X:%02X', $building, $room, $ap, 0, $building + $room + $ap);
                    AccessPoint::firstOrCreate(['mac_address' => $mac], [
                        'location_id' => $location->id, 'ap_name' => "AP-G{$building}-{$room}-{$ap}",
                    ]);
                }
            }
        }

        $categories = Category::all();
        $accessPoints = AccessPoint::all();
        for ($number = 1; $number <= 100; $number++) {
            $device = Device::firstOrCreate(['device_code' => sprintf('ESP%03d', $number)], [
                'category_id' => $categories[($number - 1) % $categories->count()]->id,
                'device_mac' => sprintf('48:3F:DA:54:%02X:%02X', intdiv($number, 256), $number % 256),
                'device_name' => "Aset Tracker {$number}", 'status' => 'active',
                'last_seen' => now()->subSeconds($number % 60),
            ]);
            if (!$device->device_mac) {
                $device->update(['device_mac' => sprintf('48:3F:DA:54:%02X:%02X', intdiv($number, 256), $number % 256)]);
            }
            $ap = $accessPoints[($number - 1) % $accessPoints->count()];
            CurrentLocation::updateOrCreate(['device_id' => $device->id], [
                'access_point_id' => $ap->id, 'rssi' => -35 - ($number % 45), 'updated_at' => now()->subSeconds($number % 30),
            ]);
        }

        $devices = Device::all();
        for ($number = 1; $number <= 500; $number++) {
            $device = $devices[($number - 1) % $devices->count()];
            $from = $accessPoints[($number - 1) % $accessPoints->count()];
            $to = $accessPoints[$number % $accessPoints->count()];
            LocationHistory::create(['device_id' => $device->id, 'from_access_point_id' => $from->id,
                'to_access_point_id' => $to->id, 'rssi' => -35 - ($number % 45), 'created_at' => now()->subMinutes($number)]);
        }
        for ($number = 1; $number <= 100; $number++) {
            $device = $devices[($number - 1) % $devices->count()];
            $ap = $accessPoints[($number - 1) % $accessPoints->count()];
            MqttLog::create(['device_id' => $device->id, 'topic' => 'tracker/device',
                'payload' => [
                    'device_mac' => $device->device_mac,
                    'connected_ap_mac' => $ap->mac_address,
                    'connected_ap_rssi' => -35 - ($number % 45),
                    'nearby' => [['mac' => $ap->mac_address, 'rssi' => -35 - ($number % 45)]],
                ],
                'received_at' => now()->subMinutes($number)]);
        }
    }
}
