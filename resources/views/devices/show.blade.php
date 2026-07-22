@extends('layouts.app')

@section('title', 'Detail Device - ' . $device->device_name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">{{ $device->device_name }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $device->device_code }}</p>
    </div>
    <div class="flex space-x-2">
        <a href="{{ route('devices.edit', $device) }}" class="bg-yellow-500 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-yellow-600 transition">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <a href="{{ route('devices.index') }}" class="bg-gray-100 text-gray-600 text-sm font-medium rounded-lg px-4 py-2 hover:bg-gray-200 transition">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Device Info -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-4">Informasi Device</h3>
        <div class="space-y-3">
            <div>
                <p class="text-xs text-gray-500">Kode Device</p>
                <p class="text-sm font-medium text-gray-800">{{ $device->device_code }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">MAC Address ESP</p>
                <p class="text-sm font-medium text-gray-800 font-mono">{{ $device->device_mac ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Kategori</p>
                <p class="text-sm font-medium text-gray-800">{{ $device->category?->category_name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Status</p>
                @php
                    $statusColors = [
                        'active' => 'bg-green-100 text-green-700',
                        'inactive' => 'bg-gray-100 text-gray-700',
                        'maintenance' => 'bg-yellow-100 text-yellow-700',
                    ];
                @endphp
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$device->status] ?? '' }}">
                    {{ ucfirst($device->status) }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-500">Konektivitas</p>
                <span id="detail-status-badge" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $device->is_online ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full mr-1 {{ $device->is_online ? 'bg-green-500' : 'bg-red-500' }}"></span>
                    {{ $device->is_online ? 'Online' : 'Offline' }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-500">Terakhir Online</p>
                <p id="detail-last-seen" class="text-sm text-gray-800">{{ $device->last_seen?->format('d M Y H:i:s') ?? 'Belum pernah' }}</p>
            </div>
            @if($device->description)
                <div>
                    <p class="text-xs text-gray-500">Deskripsi</p>
                    <p class="text-sm text-gray-800">{{ $device->description }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Current Location -->
    <div id="current-location-card" class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 transition-all duration-300">
        <h3 class="text-sm font-semibold text-gray-800 mb-4">Lokasi Saat Ini</h3>
        @if($device->currentLocation)
            @php
                $cl = $device->currentLocation;
                $ap = $cl->accessPoint;
                $loc = $ap?->location;
            @endphp
            <div class="space-y-3">
                <div>
                    <p class="text-xs text-gray-500">Lokasi</p>
                    <p id="detail-location" class="text-sm font-medium text-gray-800">{{ $loc?->location_name ?? '-' }}</p>
                    @if($cl?->nearest_ap_id)
                        <p id="detail-movement" class="text-xs text-blue-600 font-medium mt-1">
                            <i class="fas fa-arrow-right text-[10px] mr-1"></i> Mendekati: {{ $cl->nearestAccessPoint?->location?->location_name ?? $cl->nearestAccessPoint?->ap_name }}
                        </p>
                    @else
                        <p id="detail-movement" class="text-xs text-blue-600 font-medium mt-1 hidden"></p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-gray-500">Gedung / Lantai</p>
                    <p id="detail-building" class="text-sm text-gray-800">{{ $loc?->building ?? '-' }} / Lt. {{ $loc?->floor ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Access Point</p>
                    <p id="detail-ap-name" class="text-sm text-gray-800">{{ $ap?->ap_name ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $ap?->mac_address }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Signal (RSSI)</p>
                    @php
                        $rssiLevel = $device->rssi_level;
                        $rssiColor = match($rssiLevel) {
                            'good' => 'text-green-600',
                            'fair' => 'text-yellow-600',
                            default => 'text-red-600'
                        };
                    @endphp
                    <p id="detail-rssi" class="text-sm font-medium {{ $rssiColor }}">{{ $cl->rssi }} dBm ({{ ucfirst($rssiLevel) }})</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Terakhir Update</p>
                    <p id="detail-last-update" class="text-sm text-gray-800">{{ $cl->updated_at?->diffForHumans() }}</p>
                </div>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-map-marker-alt text-3xl text-gray-300 mb-2"></i>
                <p class="text-sm text-gray-400">Belum ada data lokasi</p>
            </div>
        @endif
    </div>

    <!-- Movement Stats -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-4">Statistik</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                <span class="text-sm text-blue-700">Total Perpindahan</span>
                <span class="text-lg font-bold text-blue-700">{{ $device->locationHistories()->count() }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <span class="text-sm text-green-700">Hari Ini</span>
                <span class="text-lg font-bold text-green-700">
                    {{ $device->locationHistories()->where('created_at', '>=', today())->count() }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-800">Grafik RSSI</h3>
            <span class="text-xs text-gray-400">20 pesan terakhir</span>
        </div>
        @if($rssiReadings->isNotEmpty())
            <div class="h-56"><canvas id="rssiChart"></canvas></div>
        @else
            <div class="h-56 flex items-center justify-center text-sm text-gray-400">Belum ada data sinyal.</div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Riwayat MQTT Terbaru</h3>
            <a href="{{ route('history.mqtt-logs', ['device' => $device->id]) }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Lihat semua</a>
        </div>
        <div class="max-h-72 overflow-y-auto divide-y divide-gray-100">
            @forelse($mqttLogs as $log)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-mono text-gray-600 truncate">{{ $log->topic }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $log->received_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <span class="text-xs font-medium text-gray-700 whitespace-nowrap">{{ $log->payload['rssi'] ?? '-' }} dBm</span>
                </div>
            @empty
                <div class="h-56 flex items-center justify-center text-sm text-gray-400">Belum ada MQTT log.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Location History -->
<div class="mt-6 bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="p-5 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-800">Riwayat Perpindahan (50 Terakhir)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dari</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase"></th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ke</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">RSSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($histories as $history)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $history->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <p class="text-sm text-gray-800">{{ $history->fromAccessPoint?->ap_name }}</p>
                            <p class="text-xs text-gray-500">{{ $history->fromAccessPoint?->location?->location_name }}</p>
                        </td>
                        <td class="px-5 py-3 text-center"><i class="fas fa-arrow-right text-gray-400"></i></td>
                        <td class="px-5 py-3">
                            <p class="text-sm text-gray-800">{{ $history->toAccessPoint?->ap_name }}</p>
                            <p class="text-xs text-gray-500">{{ $history->toAccessPoint?->location?->location_name }}</p>
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $history->rssi }} dBm</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada riwayat perpindahan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('device-location-updated', (e) => {
    const data = e.detail;
    if (data.id === {{ $device->id }}) {
        const statusBadge = document.getElementById('detail-status-badge');
        if (statusBadge) {
            statusBadge.className = data.is_online 
                ? 'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700'
                : 'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700';
            statusBadge.innerHTML = data.is_online 
                ? '<span class="w-1.5 h-1.5 rounded-full mr-1 bg-green-500"></span> Online'
                : '<span class="w-1.5 h-1.5 rounded-full mr-1 bg-red-500"></span> Offline';
        }
        
        const lastSeen = document.getElementById('detail-last-seen');
        if (lastSeen && data.last_seen) lastSeen.textContent = 'Baru saja';
        
        const loc = document.getElementById('detail-location');
        if (loc) loc.textContent = data.location || '-';
        
        const movement = document.getElementById('detail-movement');
        if (movement) {
            if (data.nearest_location || data.nearest_ap) {
                movement.innerHTML = `<i class="fas fa-arrow-right text-[10px] mr-1"></i> Mendekati: ${data.nearest_location || data.nearest_ap}`;
                movement.classList.remove('hidden');
            } else {
                movement.classList.add('hidden');
            }
        }
        
        const building = document.getElementById('detail-building');
        if (building) building.textContent = (data.building || '-') + (data.floor ? ' / Lt. ' + data.floor : '');
        
        const apName = document.getElementById('detail-ap-name');
        if (apName) apName.textContent = data.access_point || '-';
        
        const rssi = document.getElementById('detail-rssi');
        if (rssi && data.rssi) {
            let level = 'Lemah'; let color = 'text-red-600';
            if (data.rssi >= -55) { level = 'Good'; color = 'text-green-600'; }
            else if (data.rssi >= -70) { level = 'Fair'; color = 'text-yellow-600'; }
            rssi.className = 'text-sm font-medium ' + color;
            rssi.textContent = data.rssi + ' dBm (' + level + ')';
        }
        
        const lastUpdate = document.getElementById('detail-last-update');
        if (lastUpdate) lastUpdate.textContent = 'Baru saja';
        
        const currentLocCard = document.getElementById('current-location-card');
        if (currentLocCard) {
            currentLocCard.classList.add('ring-2', 'ring-blue-400', 'bg-blue-50');
            setTimeout(() => currentLocCard.classList.remove('ring-2', 'ring-blue-400', 'bg-blue-50'), 1000);
        }
    }
});
</script>
@if($rssiReadings->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('rssiChart'), {
        type: 'line',
        data: {
            labels: @json($rssiReadings->pluck('label')),
            datasets: [{
                label: 'RSSI', data: @json($rssiReadings->pluck('rssi')),
                borderColor: '#2563EB', backgroundColor: 'rgba(37, 99, 235, .08)',
                fill: true, tension: .35, borderWidth: 2, pointRadius: 2,
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { suggestedMin: -100, suggestedMax: -25, title: { display: true, text: 'dBm' } }, x: { grid: { display: false } } },
        },
    });
});
</script>
@endif
@endpush
