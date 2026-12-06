@php($s = $service ?? null)

<div class="space-y-6">
    <div>
        <label class="mb-2 block text-lg font-semibold">Jenis Layanan</label>
        <select name="type"
                class="select select-lg w-full text-lg @error('type') select-error @enderror">
            <option value="">-- Pilih jenis --</option>
            @foreach (\App\Models\Service::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('type', $s?->type) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-lg font-semibold">Nama Layanan</label>
        <input type="text" name="name" value="{{ old('name', $s?->name) }}"
               placeholder="Contoh: Paket Mandi Basic / Vaksin Rabies / Kamar Standard"
               class="input input-lg w-full text-lg @error('name') input-error @enderror">
        @error('name') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-lg font-semibold">Deskripsi</label>
        <textarea name="description" rows="4"
                  placeholder="Keterangan singkat tentang layanan"
                  class="textarea textarea-lg w-full text-lg @error('description') textarea-error @enderror">{{ old('description', $s?->description) }}</textarea>
        @error('description') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div>
            <label class="mb-2 block text-lg font-semibold">Harga (Rp)</label>
            <input type="number" name="price" min="0"
                   value="{{ old('price', $s ? (int) $s->price : null) }}"
                   placeholder="50000"
                   class="input input-lg w-full text-lg @error('price') input-error @enderror">
            @error('price') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-lg font-semibold">Satuan Harga</label>
            <input type="text" name="price_unit" list="daftar-satuan"
                   value="{{ old('price_unit', $s?->price_unit) }}"
                   placeholder="per sesi"
                   class="input input-lg w-full text-lg @error('price_unit') input-error @enderror">
            <datalist id="daftar-satuan">
                <option value="per sesi">
                <option value="per malam">
                <option value="per kunjungan">
                <option value="per ekor">
            </datalist>
            @error('price_unit') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-lg font-semibold">Durasi (menit)</label>
            <input type="number" name="duration_minutes" min="1"
                   value="{{ old('duration_minutes', $s?->duration_minutes) }}"
                   placeholder="60 (boleh kosong)"
                   class="input input-lg w-full text-lg @error('duration_minutes') input-error @enderror">
            @error('duration_minutes') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <label class="flex cursor-pointer items-center gap-4 rounded-box border border-base-300 p-4">
        <input type="checkbox" name="is_active" value="1"
               class="toggle toggle-success toggle-lg"
               @checked(old('is_active', $s?->is_active ?? true))>
        <span>
            <span class="block text-lg font-semibold">Layanan aktif</span>
            <span class="block text-base opacity-70">Kalau dimatikan, layanan tidak bisa dipesan pelanggan.</span>
        </span>
    </label>
</div>