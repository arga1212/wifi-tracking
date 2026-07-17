<div class="space-y-4">
    <div>
        <label for="location_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi <span class="text-red-500">*</span></label>
        <input type="text" name="location_name" id="location_name" value="{{ old('location_name', $location->location_name ?? '') }}"
            placeholder="Contoh: Ruang Server" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
        @error('location_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="building" class="block text-sm font-medium text-gray-700 mb-1">Gedung <span class="text-red-500">*</span></label>
        <input type="text" name="building" id="building" value="{{ old('building', $location->building ?? '') }}"
            placeholder="Contoh: Gedung A" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
        @error('building') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="floor" class="block text-sm font-medium text-gray-700 mb-1">Lantai <span class="text-red-500">*</span></label>
        <input type="text" name="floor" id="floor" value="{{ old('floor', $location->floor ?? '') }}"
            placeholder="Contoh: 2" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
        @error('floor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="description" id="description" rows="3" placeholder="Deskripsi lokasi (opsional)"
            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">{{ old('description', $location->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
