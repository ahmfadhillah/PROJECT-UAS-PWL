@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral sm:text-4xl">Daftar Produk</h2>
            <p class="mt-0.5 text-base opacity-70 sm:mt-1 sm:text-xl">{{ $products->count() }} produk</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-md sm:btn-lg w-full sm:w-auto gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Produk
        </a>
    </div>

    {{-- Tampilan Kartu untuk Layar Ponsel (Mobile) --}}
    <div class="grid grid-cols-1 gap-3 md:hidden">
        @forelse ($products as $product)
            <div class="rounded-box bg-base-100 p-4 shadow-sm border border-base-300/60">
                <div class="flex items-start gap-3.5">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="h-20 w-20 shrink-0 rounded-xl border border-base-300 bg-white object-cover"
                             alt="{{ $product->name }}">
                    @else
                        <div class="h-20 w-20 shrink-0 rounded-xl bg-base-300"></div>
                    @endif

                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                            <span class="badge badge-secondary badge-sm font-semibold whitespace-nowrap">
                                {{ $product->category->name }}
                            </span>
                            <span class="text-xs font-medium opacity-50">#{{ $loop->iteration }}</span>
                        </div>

                        <h3 class="text-base font-bold leading-snug text-base-content">
                            {{ $product->name }}
                        </h3>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5">
                            <span class="text-base font-extrabold text-neutral">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>

                            <div class="flex items-center gap-1.5 text-xs">
                                <span class="font-semibold opacity-75">Stok: {{ $product->stock }}</span>
                                @if ($product->isLowStock())
                                    <span class="badge badge-error badge-xs py-2 px-2 font-semibold text-white whitespace-nowrap">
                                        Stok menipis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-end gap-2 border-t border-base-200 pt-2.5">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-ghost">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                          onsubmit="event.preventDefault(); konfirmasiHapus(this, @js($product->name))">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-error btn-outline">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-box bg-base-100 py-8 text-center opacity-50 shadow-sm">
                Belum ada produk.
            </div>
        @endforelse
    </div>

    {{-- Tampilan Tabel untuk Tablet & Desktop --}}
    <div class="hidden md:block overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table tabel-produk text-center">
            <thead>
                <tr>
                    <th class="w-16 text-center">No</th>
                    <th class="w-28 text-center">Gambar</th>
                    <th class="min-w-56 text-left">Nama</th>
                    <th class="whitespace-nowrap text-center">Kategori</th>
                    <th class="whitespace-nowrap text-center">Harga</th>
                    <th class="whitespace-nowrap text-center">Stok</th>
                    <th class="whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $loop->iteration }}</td>
                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="mx-auto h-20 w-20 rounded-lg border border-base-300 bg-white object-cover" alt="{{ $product->name }}">
                            @else
                                <div class="mx-auto h-20 w-20 rounded-lg bg-base-300"></div>
                            @endif
                        </td>
                        <td class="text-left font-medium leading-snug">{{ $product->name }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge badge-secondary whitespace-nowrap">{{ $product->category->name }}</span>
                        </td>
                        <td class="whitespace-nowrap font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <span>{{ $product->stock }}</span>
                                @if ($product->isLowStock())
                                    <span class="badge badge-error font-semibold text-white whitespace-nowrap">Stok menipis</span>
                                @endif
                            </div>
                        </td>
                        <td class="whitespace-nowrap">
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
