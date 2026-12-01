@php($p = $product ?? null)

<div>
    <label class="block text-sm font-medium">Kategori</label>
    <select name="category_id" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $p?->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium">Nama Produk</label>
    <input type="text" name="name" value="{{ old('name', $p?->name) }}"
           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium">Deskripsi</label>
    <textarea name="description" rows="3"
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('description', $p?->description) }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $p?->price) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $p?->stock ?? 0) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        @error('stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Batas Stok Menipis</label>
        <input type="number" name="min_stock" value="{{ old('min_stock', $p?->min_stock ?? 5) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        @error('min_stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium">Gambar (jpg, png, webp, maks 2 MB)</label>
    @if ($p?->image)
        <img src="{{ asset('storage/' . $p->image) }}" class="mb-2 h-24 w-24 rounded-lg object-cover" alt="">
    @endif
    <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm">
    @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>