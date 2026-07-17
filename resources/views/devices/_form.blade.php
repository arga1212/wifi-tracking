<div class="space-y-4">
    <div>
        <label for="device_code" class="block text-sm font-medium text-gray-700 mb-1">Kode Device <span class="text-red-500">*</span></label>
        <input type="text" name="device_code" id="device_code" value="{{ old('device_code', $device->device_code ?? '') }}"
            placeholder="Contoh: ESP32-001" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        @error('device_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="device_mac" class="block text-sm font-medium text-gray-700 mb-1">MAC Address ESP <span class="text-red-500">*</span></label>
        <input type="text" name="device_mac" id="device_mac" value="{{ old('device_mac', $device->device_mac ?? '') }}"
            placeholder="Contoh: 48:3F:DA:54:DA:D8" class="w-full text-sm font-mono uppercase border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        <p class="text-xs text-gray-500 mt-1">Harus sama dengan <code>device_mac</code> yang dikirim ESP32.</p>
        @error('device_mac') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="device_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Device <span class="text-red-500">*</span></label>
        <input type="text" name="device_name" id="device_name" value="{{ old('device_name', $device->device_name ?? '') }}"
            placeholder="Contoh: Laptop IT-Dept" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        @error('device_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
        <select name="category_id" id="category_id" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
            <option value="">Pilih Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $device->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->category_name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
        <select name="status" id="status" class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500">
            <option value="active" {{ old('status', $device->status ?? 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ old('status', $device->status ?? '') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            <option value="maintenance" {{ old('status', $device->status ?? '') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="description" id="description" rows="3" placeholder="Deskripsi device (opsional)"
            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $device->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
