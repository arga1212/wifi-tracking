<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = new App\Services\MqttProcessingService();
$service->processPayload('test', [
    'device_mac' => '68:C6:3A:F0:66:F3',
    'connected_ap_mac' => '0C:80:63:3D:77:22',
    'connected_ap_rssi' => -58,
    'nearby' => [
        ['mac' => '0C:80:63:3D:77:22', 'rssi' => -51],
        ['mac' => '0E:80:63:3D:77:22', 'rssi' => -52]
    ]
]);

echo json_encode(App\Models\CurrentLocation::with('nearestAccessPoint')->first());
