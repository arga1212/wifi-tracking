@extends('layouts.app')

@section('title', 'Detail Lokasi - ' . $location->location_name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">{{ $location->location_name }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $location->building }} - Lantai {{ $location->floor }}</p>
    </div>
    <a href="{{ route('locations.index') }}" class="bg-gray-100 text-gray-600 text-sm font-medium rounded-lg px-4 py-2 hover:bg-gray-200">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<!-- Access Points in this location -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="p-5 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-800">Access Points di Lokasi Ini</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Access Point</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">MAC Address</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device Terhubung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($location->accessPoints as $ap)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm font-medium text-gray-800">{{ $ap->ap_name }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600 font-mono">{{ $ap->mac_address }}</td>
                        <td class="px-5 py-3">
                            @if($ap->currentLocations->count() > 0)
                                <div class="space-y-1">
                                    @foreach($ap->currentLocations as $cl)
                                        <div class="flex items-center space-x-2">
                                            <span class="w-2 h-2 rounded-full {{ $cl->device->is_online ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                            <span class="text-sm text-gray-700">{{ $cl->device->device_name }}</span>
                                            <span class="text-xs text-gray-400">({{ $cl->rssi }} dBm)</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-sm text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada access point</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
