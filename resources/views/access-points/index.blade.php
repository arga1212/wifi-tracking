@extends('layouts.app')

@section('title', 'Daftar Access Point')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Daftar Access Point</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola access point WiFi</p>
    </div>
    <a href="{{ route('access-points.create') }}" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2.5 hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Tambah AP
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari AP atau MAC..."
            class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        <select name="location" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
            <option value="">Semua Lokasi</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" {{ request('location') == $loc->id ? 'selected' : '' }}>{{ $loc->location_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-blue-700">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
    </form>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama AP</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">MAC Address</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($accessPoints as $ap)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-sm font-medium text-gray-800">{{ $ap->ap_name }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600 font-mono">{{ $ap->mac_address }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $ap->location->location_name }} ({{ $ap->location->building }})</td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('access-points.edit', $ap) }}" class="text-yellow-600 hover:text-yellow-700"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('access-points.destroy', $ap) }}" class="inline" onsubmit="return confirm('Hapus access point ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($accessPoints->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $accessPoints->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
