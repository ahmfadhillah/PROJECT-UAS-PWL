@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="max-w-3xl rounded-box bg-base-100 p-8 shadow-sm">
        <h2 class="mb-1 text-3xl font-bold text-neutral">Kategori Baru</h2>
        <p class="mb-6 text-lg opacity-70">Isi nama kategori produk, misalnya Dry Food atau Aksesoris.</p>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <label class="form-control w-full">
                <span class="mb-2 block text-lg font-semibold">Nama Kategori</span>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Dry Food"
                       class="input input-bordered input-lg w-full text-lg @error('name') input-error @enderror"
                       autofocus required>
                @error('name')
                    <span class="mt-2 block text-base text-error">{{ $message }}</span>
                @enderror
            </label>

            <div class="mt-8 flex items-center gap-3">
                <button type="submit" class="btn btn-primary btn-lg px-8">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-lg">Batal</a>
            </div>
        </form>
    </div>
@endsection