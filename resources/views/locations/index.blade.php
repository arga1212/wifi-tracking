@extends('layouts.app')

@section('title', 'Daftar Lokasi')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Daftar Lokasi</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola lokasi gedung dan area</p>
    </div>
    <a href="{{ route('locations.create') }}" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-4 py-2.5 hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Tambah Lokasi
    </a>
</div>

<!-- Search -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" class="flex space-x-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari lokasi atau gedung..."
            class="flex-1 text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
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
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gedung</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lantai</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah AP</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($locations as $location)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <a href="{{ route('locations.show', $location) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                {{ $location->location_name }}
                            </a>
                            @if($location->description)
                                <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($location->description, 50) }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-600">{{ $location->building }}</td>
                        <td class="px-5 py-3 text-sm text-gray-600">Lt. {{ $location->floor }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                {{ $location->access_points_count }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('locations.show', $location) }}" class="text-blue-600 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('locations.edit', $location) }}" class="text-yellow-600 hover:text-yellow-700"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('locations.destroy', $location) }}" class="inline" onsubmit="return confirm('Hapus lokasi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-gray-400">Belum ada data lokasi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($locations->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $locations->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
