<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'online_interval' => Setting::get('online_interval', 15),
            'mqtt_host' => Setting::get('mqtt_host', config('mqtt.host')),
            'mqtt_port' => Setting::get('mqtt_port', config('mqtt.port')),
            'mqtt_username' => Setting::get('mqtt_username', config('mqtt.username')),
            'mqtt_password' => Setting::get('mqtt_password', config('mqtt.password')),
            'mqtt_topic' => Setting::get('mqtt_topic', 'tracker/device'),
            'data_retention_days' => Setting::get('data_retention_days', 90),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'online_interval' => 'required|integer|min:5|max:300',
            'mqtt_host' => 'required|string|max:255',
            'mqtt_port' => 'required|integer|min:1|max:65535',
            'mqtt_username' => 'nullable|string|max:255',
            'mqtt_password' => 'nullable|string|max:255',
            'mqtt_topic' => 'required|string|max:255',
            'data_retention_days' => 'required|integer|min:7|max:365',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil disimpan');
    }
}
