<?php

namespace App\Console\Commands;

use App\Services\MqttProcessingService;
use App\Models\Setting;
use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttListenCommand extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen to MQTT broker for device tracking messages';

    public function handle(MqttProcessingService $mqttService): int
    {
        $host = Setting::get('mqtt_host', config('mqtt.host', '127.0.0.1'));
        $port = (int) Setting::get('mqtt_port', config('mqtt.port', 1883));
        $topic = Setting::get('mqtt_topic', config('mqtt.topic', 'tracker/device'));
        $username = Setting::get('mqtt_username', config('mqtt.username'));
        $password = Setting::get('mqtt_password', config('mqtt.password'));

        Setting::set('mqtt_connection_status', 'connecting');
        register_shutdown_function(function () {
            Setting::set('mqtt_connection_status', 'disconnected');
        });

        $this->info("Connecting to MQTT broker at {$host}:{$port}...");
        $this->info("Subscribing to topic: {$topic}");

        try {
            $connectionSettings = new ConnectionSettings();

            if ($username) {
                $connectionSettings = $connectionSettings
                    ->setUsername($username)
                    ->setPassword($password);
            }

            $mqtt = new MqttClient($host, $port, 'asset-tracker-' . uniqid());
            $mqtt->connect($connectionSettings, true);
            Setting::set('mqtt_connection_status', 'connected');
            Setting::set('mqtt_connected_at', now()->toDateTimeString());

            $mqtt->subscribe($topic, function (string $topic, string $message) use ($mqttService) {
                $this->line("[" . now()->format('H:i:s') . "] Received on {$topic}");
                Setting::set('mqtt_last_message_at', now()->toDateTimeString());

                $payload = json_decode($message, true);

                if (!is_array($payload)) {
                    $this->warn("  Invalid JSON payload: {$message}");
                    return;
                }

                $this->line("  Device: " . ($payload['device_code'] ?? 'unknown'));
                $mqttService->processPayload($topic, $payload);
            }, 0);

            $this->info('Listening for messages... (Ctrl+C to stop)');
            $mqtt->loop(true);

        } catch (\Exception $e) {
            Setting::set('mqtt_connection_status', 'disconnected');
            $this->error('MQTT Error: ' . $e->getMessage());
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
