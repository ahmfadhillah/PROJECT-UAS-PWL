@php($s = $service ?? null)

<div>
    <label class="block text-sm font-medium">Jenis Layanan</label>
    <select name="type" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        <option value="">-- Pilih jenis --</option>
        @foreach (\App\Models\Service::TYPES as $key => $label)
            <option value="{{ $key }}" @selected(old('type', $s?->type) === $key)>{{ $label }}</option>
        @endforeach
    </select>
    @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium">Nama Layanan</label>
    <input type="text" name="name" value="{{ old('name', $s?->name) }}"
           placeholder="Contoh: Paket Mandi Basic / Vaksin Rabies / Kamar Standard"
           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium">Deskripsi</label>
    <textarea name="description" rows="3"
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('description', $s?->description) }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium">Harga (Rp)</label>
    <input type="number" name="price" value="{{ old('price', $s?->price) }}"
           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
    @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $s?->is_active ?? true))>
    Layanan aktif (bisa dipesan)
</label>