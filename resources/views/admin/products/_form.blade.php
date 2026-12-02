@php($p = $product ?? null)

<div class="space-y-6">
    <div>
        <label class="mb-2 block text-lg font-semibold">Kategori</label>
        <select name="category_id"
                class="select select-lg w-full text-lg @error('category_id') select-error @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $p?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-lg font-semibold">Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $p?->name) }}"
               placeholder="Contoh: Whiskas Junior 1 kg"
               class="input input-lg w-full text-lg @error('name') input-error @enderror">
        @error('name') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-lg font-semibold">Deskripsi</label>
        <textarea name="description" rows="4"
                  placeholder="Keterangan singkat tentang produk"
                  class="textarea textarea-lg w-full text-lg @error('description') textarea-error @enderror">{{ old('description', $p?->description) }}</textarea>
        @error('description') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div>
            <label class="mb-2 block text-lg font-semibold">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $p?->price) }}"
                   placeholder="10000"
                   class="input input-lg w-full text-lg @error('price') input-error @enderror">
            @error('price') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-lg font-semibold">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $p?->stock ?? 0) }}"
                   class="input input-lg w-full text-lg @error('stock') input-error @enderror">
            @error('stock') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-lg font-semibold">Batas Stok Menipis</label>
            <input type="number" name="min_stock" value="{{ old('min_stock', $p?->min_stock ?? 5) }}"
                   class="input input-lg w-full text-lg @error('min_stock') input-error @enderror">
            <p class="mt-2 text-base opacity-70">Admin diberi peringatan kalau stok sama dengan atau kurang dari angka ini.</p>
            @error('min_stock') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-2 block text-lg font-semibold">Gambar Produk</label>
        @if ($p?->image)
            <img src="{{ asset('storage/' . $p->image) }}"
                 class="mb-3 h-32 w-32 rounded-lg border border-base-300 object-cover" alt="{{ $p->name }}">
            <p class="mb-2 text-base opacity-70">Pilih file baru hanya kalau ingin mengganti gambar.</p>
        @endif
        <input type="file" name="image" accept="image/*"
               class="file-input file-input-lg w-full text-lg @error('image') file-input-error @enderror">
        <p class="mt-2 text-base opacity-70">Format jpg, png, atau webp. Maksimal 2 MB.</p>
        @error('image') <p class="mt-2 text-base text-error">{{ $message }}</p> @enderror
    </div>
</div>