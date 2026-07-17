@extends('layouts.app')

@section('title', 'Daftar Device')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Daftar Device</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola perangkat yang terdaftar</p>
    </div>
    <a href="{{ route('devices.create') }}" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2.5 hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Tambah Device
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, atau MAC..."
            class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        <select name="category" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
            @endforeach
        </select>
        <select name="status" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-blue-700">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi Saat Ini</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terakhir Online</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($devices as $device)
                    @php
                        $cl = $device->currentLocation;
                        $ap = $cl?->accessPoint;
                        $loc = $ap?->location;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $device->device_name }}</p>
                                <p class="text-xs text-gray-500">{{ $device->device_code }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $device->device_mac ?? 'MAC belum diatur' }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $device->category?->category_name ?? '-' }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $loc ? "{$loc->location_name}" : '-' }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statusColors = [
                                    'active' => 'bg-green-100 text-green-700',
                                    'inactive' => 'bg-gray-100 text-gray-700',
                                    'maintenance' => 'bg-yellow-100 text-yellow-700',
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$device->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($device->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-500">{{ $device->last_seen?->diffForHumans() ?? 'Belum pernah' }}</td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('devices.show', $device) }}" class="text-blue-600 hover:text-blue-700" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('devices.edit', $device) }}" class="text-yellow-600 hover:text-yellow-700" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('devices.destroy', $device) }}" class="inline"
                                    onsubmit="return confirm('Hapus device ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-400">
                            <i class="fas fa-inbox text-2xl mb-2"></i>
                            <p>Belum ada device terdaftar</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($devices->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $devices->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
