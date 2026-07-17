<div class="space-y-4">
    <div>
        <label for="ap_name" class="block text-sm font-medium text-gray-700 mb-1">Nama AP <span class="text-red-500">*</span></label>
        <input type="text" name="ap_name" id="ap_name" value="{{ old('ap_name', $accessPoint->ap_name ?? '') }}"
            placeholder="Contoh: AP-Lantai2-Ruang-IT" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
        @error('ap_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="mac_address" class="block text-sm font-medium text-gray-700 mb-1">MAC Address <span class="text-red-500">*</span></label>
        <input type="text" name="mac_address" id="mac_address" value="{{ old('mac_address', $accessPoint->mac_address ?? '') }}"
            placeholder="Contoh: AA:BB:CC:DD:EE:FF" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 font-mono">
        @error('mac_address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="location_id" class="block text-sm font-medium text-gray-700 mb-1">Lokasi <span class="text-red-500">*</span></label>
        <select name="location_id" id="location_id" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih Lokasi</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" {{ old('location_id', $accessPoint->location_id ?? '') == $loc->id ? 'selected' : '' }}>
                    {{ $loc->location_name }} ({{ $loc->building }}, Lt. {{ $loc->floor }})
                </option>
            @endforeach
        </select>
        @error('location_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="description" id="description" rows="3" placeholder="Deskripsi (opsional)"
            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">{{ old('description', $accessPoint->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
