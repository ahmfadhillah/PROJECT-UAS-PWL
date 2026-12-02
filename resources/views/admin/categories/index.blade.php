@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table">
            <thead>
                <tr class="bg-base-300/50">
                    <th>Nama</th>
                    <th>Slug</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="hover:bg-base-200">
                        <td class="font-medium">{{ $category->name }}</td>
                        <td><span class="badge badge-ghost">{{ $category->slug }}</span></td>
                        <td class="text-right">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-ghost">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-error btn-outline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center opacity-50">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection