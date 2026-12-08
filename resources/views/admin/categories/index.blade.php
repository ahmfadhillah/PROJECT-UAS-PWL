@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral sm:text-4xl">Daftar Kategori</h2>
            <p class="mt-0.5 text-base opacity-70 sm:mt-1 sm:text-xl">{{ $categories->count() }} kategori produk</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-md sm:btn-lg w-full sm:w-auto gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Kategori
        </a>
    </div>

       <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table text-center">
            <thead>
                <tr>
                    <th class="w-16 text-center">No</th>
                    <th class="w-2/5 text-center">Nama</th>
                    <th class="w-1/4 text-center">Jumlah Produk</th>
                    <th class="w-1/4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap font-medium">{{ $category->name }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge badge-secondary badge-lg whitespace-nowrap">{{ $category->products_count }} produk</span>
                        </td>
                        <td>
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-ghost">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="event.preventDefault(); konfirmasiHapus(this, @js($category->name))">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error btn-outline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center opacity-50">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection