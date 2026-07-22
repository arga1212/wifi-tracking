@extends('layouts.app')

@section('title', 'Monitoring Real-time')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Monitoring Real-time</h1>
    <p class="text-sm text-gray-500 mt-1">Pantau posisi aset secara langsung</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('monitoring.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">
        <div>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari device..." class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <select name="category" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <select name="location" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Lokasi</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" {{ request('location') == $loc->id ? 'selected' : '' }}>{{ $loc->location_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <select name="status" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="online" {{ request('status') == 'online' ? 'selected' : '' }}>Online</option>
                <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>Offline</option>
            </select>
        </div>
        <div>
            <select name="rssi" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Sinyal</option>
                <option value="good" {{ request('rssi') === 'good' ? 'selected' : '' }}>Baik (≥ -55 dBm)</option>
                <option value="fair" {{ request('rssi') === 'fair' ? 'selected' : '' }}>Cukup (-56 s/d -70)</option>
                <option value="weak" {{ request('rssi') === 'weak' ? 'selected' : '' }}>Lemah (&lt; -70)</option>
            </select>
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="flex-1 bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-blue-700 transition">
                <i class="fas fa-search mr-1"></i> Filter
            </button>
            <a href="{{ route('monitoring.index') }}" class="bg-gray-100 text-gray-600 text-sm font-medium rounded-lg px-3 py-2 hover:bg-gray-200 transition">
                <i class="fas fa-times"></i>
            </a>
        </div>
    </form>
</div>

<!-- Device Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="device-grid">
    @forelse($devices as $device)
        @php
            $cl = $device->currentLocation;
            $ap = $cl?->accessPoint;
            $loc = $ap?->location;
            $isOnline = $device->is_online;
        @endphp
        <div id="device-card-{{ $device->id }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 hover:shadow-md transition-all duration-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center space-x-3">
                    <div class="device-icon-bg w-10 h-10 rounded-lg flex items-center justify-center {{ $isOnline ? 'bg-green-50' : 'bg-gray-100' }}">
                        <i class="device-icon fas fa-microchip {{ $isOnline ? 'text-green-600' : 'text-gray-400' }}"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-800">{{ $device->device_name }}</h4>
                        <p class="text-xs text-gray-500">{{ $device->device_code }}</p>
                    </div>
                </div>
                <span class="device-status-badge inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $isOnline ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    <span class="device-status-dot w-1.5 h-1.5 rounded-full mr-1 {{ $isOnline ? 'bg-green-500' : 'bg-red-500' }}"></span>
                    <span class="device-status-text">{{ $isOnline ? 'Online' : 'Offline' }}</span>
                </span>
            </div>

            <div class="space-y-2 text-xs text-gray-600">
                <div class="flex items-center">
                    <i class="fas fa-tag w-4 text-gray-400"></i>
                    <span class="ml-2">{{ $device->category?->category_name ?? '-' }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-building w-4 text-gray-400"></i>
                    <div class="flex flex-col ml-2">
                        <span class="device-location">{{ $loc ? "{$loc->location_name} ({$loc->building})" : '-' }}</span>
                        @if($cl?->nearest_ap_id)
                            <span class="device-movement text-blue-600 font-medium mt-0.5">
                                <i class="fas fa-arrow-right text-[10px] mr-1"></i> Mendekati: {{ $cl->nearestAccessPoint?->location?->location_name ?? $cl->nearestAccessPoint?->ap_name }}
                            </span>
                        @else
                            <span class="device-movement text-blue-600 font-medium mt-0.5 hidden"></span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-tower-broadcast w-4 text-gray-400"></i>
                    <span class="device-ap ml-2">{{ $ap?->ap_name ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-signal w-4 text-gray-400"></i>
                        <span class="device-rssi ml-2">RSSI: {{ $cl?->rssi ?? '-' }} dBm</span>
                    </div>
                    <span class="device-rssi-level font-medium"></span>
                </div>
                <div class="flex items-center text-gray-400">
                    <i class="fas fa-clock w-4"></i>
                    <span class="device-last-seen ml-2">{{ $device->last_seen?->diffForHumans() ?? 'Belum terdeteksi' }}</span>
                </div>
            </div>

            <div class="mt-3 pt-3 border-t border-gray-100">
                <a href="{{ route('devices.show', $device) }}" class="text-xs text-blue-600 hover:text-blue-700 font-medium">
                    Detail <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-satellite-dish text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Belum ada device yang terdeteksi</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $devices->withQueryString()->links() }}
</div>
@endsection

@push('scripts')
<script>
    window.addEventListener('device-location-updated', (e) => {
        const device = e.detail;
        const card = document.getElementById('device-card-' + device.id);
        
        if (card) {
            // Update location
            const locEl = card.querySelector('.device-location');
            if (locEl && device.location) locEl.textContent = device.location + ' (' + device.building + ')';
            
            // Update movement
            const movementEl = card.querySelector('.device-movement');
            if (movementEl) {
                if (device.nearest_location || device.nearest_ap) {
                    movementEl.innerHTML = `<i class="fas fa-arrow-right text-[10px] mr-1"></i> Mendekati: ${device.nearest_location || device.nearest_ap}`;
                    movementEl.classList.remove('hidden');
                } else {
                    movementEl.classList.add('hidden');
                }
            }
            
            // Update AP
            const apEl = card.querySelector('.device-ap');
            if (apEl && device.access_point) apEl.textContent = device.access_point;
            
            // Update RSSI
            const rssiEl = card.querySelector('.device-rssi');
            if (rssiEl && device.rssi) rssiEl.textContent = 'RSSI: ' + device.rssi + ' dBm';
            
            // Update RSSI Level text color based on signal strength
            const rssiLvlEl = card.querySelector('.device-rssi-level');
            if (rssiLvlEl && device.rssi) {
                let level = 'Lemah'; let color = 'text-red-600';
                if (device.rssi >= -55) { level = 'Good'; color = 'text-green-600'; }
                else if (device.rssi >= -70) { level = 'Fair'; color = 'text-yellow-600'; }
                rssiLvlEl.textContent = level;
                rssiLvlEl.className = 'device-rssi-level font-medium ' + color;
            }

            // Update Last seen
            const lastSeenEl = card.querySelector('.device-last-seen');
            if (lastSeenEl) lastSeenEl.textContent = 'Baru saja (Real-time)';
            
            // Update Status Badge to Online if it was offline
            const badge = card.querySelector('.device-status-badge');
            if (badge && device.is_online) {
                badge.className = 'device-status-badge inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700';
                card.querySelector('.device-status-dot').className = 'device-status-dot w-1.5 h-1.5 rounded-full mr-1 bg-green-500';
                card.querySelector('.device-status-text').textContent = 'Online';
                
                card.querySelector('.device-icon-bg').className = 'device-icon-bg w-10 h-10 rounded-lg flex items-center justify-center bg-green-50';
                card.querySelector('.device-icon').className = 'device-icon fas fa-microchip text-green-600';
            }

            // Highlight animation
            card.classList.add('ring-2', 'ring-blue-400', 'bg-blue-50');
            setTimeout(() => {
                card.classList.remove('ring-2', 'ring-blue-400', 'bg-blue-50');
            }, 1000);
        }
    });
</script>
@endpush
