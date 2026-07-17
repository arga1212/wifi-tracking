@extends('layouts.app')

@section('title', 'MQTT Logs')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">MQTT Logs</h1>
    <p class="text-sm text-gray-500 mt-1">Log pesan MQTT yang diterima</p>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <select name="device" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
            <option value="">Semua Device</option>
            @foreach($devices as $dev)
                <option value="{{ $dev->id }}" {{ request('device') == $dev->id ? 'selected' : '' }}>{{ $dev->device_name }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
        <button type="submit" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-blue-700">
            <i class="fas fa-filter mr-1"></i> Filter
        </button>
    </form>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Topic</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payload</th>
                </tr>
            </thead>
            <tbody id="mqtt-logs-body" class="divide-y divide-gray-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $log->received_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-5 py-3 text-sm text-gray-800">{{ $log->device?->device_name ?? 'Unknown' }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600 font-mono">{{ $log->topic }}</td>
                        <td class="px-5 py-3">
                            <code class="text-xs bg-gray-100 rounded px-2 py-1 text-gray-700 block max-w-md truncate">{{ json_encode($log->payload) }}</code>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada log</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $logs->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('device-location-updated', (e) => {
    const data = e.detail;
    if (data.mqtt_log) {
        const tbody = document.getElementById('mqtt-logs-body');
        
        // Remove empty state if it exists
        const emptyState = tbody.querySelector('td[colspan="4"]');
        if (emptyState) emptyState.parentElement.remove();

        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50 bg-blue-50 transition-colors duration-1000';
        tr.innerHTML = `
            <td class="px-5 py-3 text-sm text-gray-600">${data.mqtt_log.received_at}</td>
            <td class="px-5 py-3 text-sm text-gray-800">${data.mqtt_log.device_name || 'Unknown'}</td>
            <td class="px-5 py-3 text-sm text-gray-600 font-mono">${data.mqtt_log.topic}</td>
            <td class="px-5 py-3">
                <code class="text-xs bg-gray-100 rounded px-2 py-1 text-gray-700 block max-w-md truncate">${data.mqtt_log.payload}</code>
            </td>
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
