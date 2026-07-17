@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Pengaturan</h1>
    <p class="text-sm text-gray-500 mt-1">Konfigurasi sistem tracker</p>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf @method('PUT')

            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="mqtt_host" class="block text-sm font-medium text-gray-700 mb-1">MQTT Broker</label>
                        <input type="text" name="mqtt_host" id="mqtt_host" value="{{ old('mqtt_host', $settings['mqtt_host']) }}" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500" placeholder="127.0.0.1">
                        @error('mqtt_host') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mqtt_port" class="block text-sm font-medium text-gray-700 mb-1">MQTT Port</label>
                        <input type="number" name="mqtt_port" id="mqtt_port" value="{{ old('mqtt_port', $settings['mqtt_port']) }}" min="1" max="65535" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500" placeholder="1883">
                        @error('mqtt_port') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mqtt_username" class="block text-sm font-medium text-gray-700 mb-1">MQTT Username <span class="text-gray-400">(opsional)</span></label>
                        <input type="text" name="mqtt_username" id="mqtt_username" value="{{ old('mqtt_username', $settings['mqtt_username']) }}" autocomplete="off" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="mqtt_password" class="block text-sm font-medium text-gray-700 mb-1">MQTT Password <span class="text-gray-400">(opsional)</span></label>
                        <input type="password" name="mqtt_password" id="mqtt_password" value="{{ old('mqtt_password', $settings['mqtt_password']) }}" autocomplete="new-password" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label for="online_interval" class="block text-sm font-medium text-gray-700 mb-1">
                        Online Interval (detik)
                    </label>
                    <input type="number" name="online_interval" id="online_interval"
                        value="{{ old('online_interval', $settings['online_interval']) }}" min="5" max="300"
                        class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Device dianggap offline jika tidak ada data lebih dari interval ini</p>
                    @error('online_interval') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="mqtt_topic" class="block text-sm font-medium text-gray-700 mb-1">
                        MQTT Topic
                    </label>
                    <input type="text" name="mqtt_topic" id="mqtt_topic"
                        value="{{ old('mqtt_topic', $settings['mqtt_topic']) }}"
                        class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 font-mono">
                    <p class="text-xs text-gray-500 mt-1">Topic MQTT untuk menerima data dari device ESP32</p>
                    @error('mqtt_topic') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="data_retention_days" class="block text-sm font-medium text-gray-700 mb-1">
                        Retensi Data (hari)
                    </label>
                    <input type="number" name="data_retention_days" id="data_retention_days"
                        value="{{ old('data_retention_days', $settings['data_retention_days']) }}" min="7" max="365"
                        class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Data MQTT log dan history yang lebih lama dari ini akan otomatis dihapus</p>
                    @error('data_retention_days') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-5 py-2.5 hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- MQTT Info Panel -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mt-6">
        <h3 class="text-sm font-semibold text-gray-800 mb-3">Informasi Koneksi MQTT</h3>
        <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Endpoint API:</span>
                <code class="text-gray-800 font-mono">POST /api/mqtt/receive</code>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Topic:</span>
                <code class="text-gray-800 font-mono">{{ $settings['mqtt_topic'] }}</code>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-200">
                <p class="text-xs text-gray-500 mb-2">Format payload ESP32:</p>
                <pre class="text-xs bg-gray-800 text-green-400 rounded-lg p-3 overflow-x-auto">{
  "device_mac": "48:3F:DA:54:DA:D8",
  "connected_ap_mac": "0E:80:63:3D:77:22",
  "connected_ap_rssi": -64,
  "nearby": []
}</pre>
            </div>
        </div>
    </div>
</div>
@endsection
