@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-bold text-neutral">Daftar Produk</h2>
            <p class="mt-1 text-xl opacity-70">{{ $products->count() }} produk</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Produk
        </a>
    </div>

    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table tabel-produk text-center">
            <thead>
                <tr>
                    <th class="w-16 text-center">No</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $loop->iteration }}</td>
                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="mx-auto h-24 w-24 rounded-lg border border-base-300 object-cover" alt="{{ $product->name }}">
                            @else
                                <div class="mx-auto h-24 w-24 rounded-lg bg-base-300"></div>
                            @endif
                        </td>
                        <td class="font-medium">{{ $product->name }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $product->category->name }}</span>
                        </td>
                        <td class="whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            <div class="flex items-center justify-center gap-2">
                                <span>{{ $product->stock }}</span>
                                @if ($product->isLowStock())
                                    <span class="badge badge-error font-semibold text-white">Stok menipis</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-ghost">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="event.preventDefault(); konfirmasiHapus(this, @js($product->name))">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error btn-outline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center opacity-50">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection