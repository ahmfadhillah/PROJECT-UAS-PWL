@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.products.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">+ Tambah Produk</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-3">Gambar</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Stok</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-6 py-3">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="h-12 w-12 rounded-lg object-cover" alt="{{ $product->name }}">
                            @else
                                <div class="h-12 w-12 rounded-lg bg-gray-200"></div>
                            @endif
                        </td>
                        <td class="px-6 py-3 font-medium">{{ $product->name }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $product->category->name }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            {{ $product->stock }}
                            @if ($product->isLowStock())
                                <span class="ml-2 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">Stok menipis</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  class="ml-3 inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection