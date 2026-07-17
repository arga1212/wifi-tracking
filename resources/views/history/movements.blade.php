@extends('layouts.app')

@section('title', 'Riwayat Perpindahan')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Riwayat Perpindahan</h1>
    <p class="text-sm text-gray-500 mt-1">Log perpindahan device antar access point</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <select name="device" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
            <option value="">Semua Device</option>
            @foreach($devices as $dev)
                <option value="{{ $dev->id }}" {{ request('device') == $dev->id ? 'selected' : '' }}>{{ $dev->device_name }}</option>
            @endforeach
        </select>
        <select name="location" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
            <option value="">Semua Lokasi</option>
            @foreach($locations as $location)
                <option value="{{ $location->id }}" {{ request('location') == $location->id ? 'selected' : '' }}>{{ $location->building }} — {{ $location->location_name }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-blue-700">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
            <a href="{{ route('history.movements.export', request()->query()) }}" class="bg-emerald-600 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-emerald-700" title="Export CSV">
                <i class="fas fa-file-csv"></i>
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dari</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase"></th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ke</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">RSSI</th>
                </tr>
            </thead>
            <tbody id="movements-body" class="divide-y divide-gray-100">
                @forelse($histories as $history)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $history->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-5 py-3">
                            <p class="text-sm font-medium text-gray-800">{{ $history->device?->device_name }}</p>
                            <p class="text-xs text-gray-500">{{ $history->device?->category?->category_name }}</p>
                        </td>
                        <td class="px-5 py-3">
                            <p class="text-sm text-gray-700">{{ $history->fromAccessPoint?->ap_name }}</p>
                            <p class="text-xs text-gray-500">{{ $history->fromAccessPoint?->location?->location_name }}</p>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <i class="fas fa-arrow-right text-blue-400"></i>
                        </td>
                        <td class="px-5 py-3">
                            <p class="text-sm text-gray-700">{{ $history->toAccessPoint?->ap_name }}</p>
                            <p class="text-xs text-gray-500">{{ $history->toAccessPoint?->location?->location_name }}</p>
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $history->rssi }} dBm</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada riwayat perpindahan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($histories->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $histories->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('device-location-updated', (e) => {
    const data = e.detail;
    if (data.movement) {
        const tbody = document.getElementById('movements-body');
        
        // Remove empty state if it exists
        const emptyState = tbody.querySelector('td[colspan="6"]');
        if (emptyState) emptyState.parentElement.remove();

        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50 bg-blue-50 transition-colors duration-1000';
        tr.innerHTML = `
            <td class="px-5 py-3 text-sm text-gray-600">${data.movement.created_at}</td>
            <td class="px-5 py-3">
                <p class="text-sm font-medium text-gray-800">${data.movement.device_name || 'Unknown'}</p>
                <p class="text-xs text-gray-500">${data.movement.category_name || '-'}</p>
            </td>
            <td class="px-5 py-3">
                <p class="text-sm text-gray-700">${data.movement.from_ap || '-'}</p>
                <p class="text-xs text-gray-500">${data.movement.from_loc || '-'}</p>
            </td>
            <td class="px-5 py-3 text-center">
                <i class="fas fa-arrow-right text-blue-400"></i>
            </td>
            <td class="px-5 py-3">
                <p class="text-sm text-gray-700">${data.movement.to_ap || '-'}</p>
                <p class="text-xs text-gray-500">${data.movement.to_loc || '-'}</p>
            </td>
            <td class="px-5 py-3 text-sm text-gray-600">${data.movement.rssi} dBm</td>
        `;
        
        tbody.insertBefore(tr, tbody.firstChild);
        
        // Fade out highlight
        setTimeout(() => {
            tr.classList.remove('bg-blue-50');
        }, 1000);
    }
});
</script>
@endpush
