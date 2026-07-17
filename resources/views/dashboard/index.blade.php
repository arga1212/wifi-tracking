@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Device</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_devices'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-microchip text-blue-600"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center text-xs">
            <span class="text-green-600 font-medium">{{ $stats['online_devices'] }} online</span>
            <span class="text-gray-400 mx-2">|</span>
            <span class="text-red-500 font-medium">{{ $stats['offline_devices'] }} offline</span>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Access Points</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_access_points'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-tower-broadcast text-purple-600"></i>
            </div>
        </div>
        <div class="mt-3 text-xs text-gray-500">
            <span>{{ $stats['total_locations'] }} lokasi di {{ $stats['total_buildings'] }} gedung</span>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Perpindahan Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['today_movements'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-route text-orange-600"></i>
            </div>
        </div>
        <div class="mt-3 text-xs text-gray-500">
            <span>Pergerakan aset tercatat</span>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Update Terakhir</p>
                <p class="text-lg font-bold text-gray-800 mt-1">
                    {{ $stats['last_mqtt_update'] ? \Carbon\Carbon::parse($stats['last_mqtt_update'])->diffForHumans() : 'Belum ada' }}
                </p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-signal text-green-600"></i>
            </div>
        </div>
        <div class="mt-3 text-xs">
            <span class="inline-flex items-center text-green-600">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-1 animate-pulse"></span>
                MQTT Aktif
            </span>
        </div>
    </div>
</div>

<!-- Charts & Tables -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Movement Chart -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-800">Grafik Perpindahan</h3>
            <select id="chartPeriod" onchange="loadChart()" class="text-xs border border-gray-200 rounded-lg px-3 py-1.5">
                <option value="daily">30 Hari</option>
                <option value="weekly">12 Minggu</option>
                <option value="monthly">12 Bulan</option>
            </select>
        </div>
        <div class="h-64">
            <canvas id="movementChart"></canvas>
        </div>
    </div>

    <!-- Top Locations -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-4">Lokasi Terpadat</h3>
        <div class="space-y-3">
            @forelse($topLocations as $loc)
                <div class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50">
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ $loc['name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $loc['building'] }}</p>
                    </div>
                    <span class="text-sm font-bold text-blue-600">{{ $loc['device_count'] }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-4">Belum ada data</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Latest Activity -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="p-5 border-b border-gray-100">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Device Terbaru Update</h3>
            <a href="{{ route('monitoring.index') }}" class="text-xs text-blue-600 hover:text-blue-700 font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">RSSI</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terakhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($latestDevices as $device)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $device->device_name }}</p>
                                <p class="text-xs text-gray-500">{{ $device->device_code }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $device->category?->category_name }}</td>
                        <td class="px-5 py-3">
                            <p class="text-sm text-gray-700">{{ $device->currentLocation?->accessPoint?->location?->location_name }}</p>
                            <p class="text-xs text-gray-500">{{ $device->currentLocation?->accessPoint?->ap_name }}</p>
                        </td>
                        <td class="px-5 py-3">
                            @php $rssi = $device->currentLocation?->rssi; @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                {{ $rssi >= -55 ? 'bg-green-100 text-green-700' : ($rssi >= -70 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $rssi }} dBm
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            @if($device->is_online)
                                <span class="inline-flex items-center text-xs font-medium text-green-600">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                                    Online
                                </span>
                            @else
                                <span class="inline-flex items-center text-xs font-medium text-gray-400">
                                    <span class="w-2 h-2 bg-gray-300 rounded-full mr-1.5"></span>
                                    Offline
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $device->last_seen?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-2"></i>
                            <p>Belum ada device yang terhubung</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let chartInstance = null;

    window.addEventListener('device-location-updated', () => window.location.reload());

    function loadChart() {
        const period = document.getElementById('chartPeriod').value;
        fetch(`/api/movement-chart?period=${period}`)
            .then(res => res.json())
            .then(data => {
                if (chartInstance) chartInstance.destroy();

                const ctx = document.getElementById('movementChart').getContext('2d');
                chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Perpindahan',
                            data: data.data,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.05)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, grid: { color: '#f3f4f6' } }
                        }
                    }
                });
            });
    }

    // Initial load with passed data
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('movementChart').getContext('2d');
        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($movementChart['labels']),
                datasets: [{
                    label: 'Perpindahan',
                    data: @json($movementChart['data']),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.05)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } }
                }
            }
        });
    });
</script>
@endpush
