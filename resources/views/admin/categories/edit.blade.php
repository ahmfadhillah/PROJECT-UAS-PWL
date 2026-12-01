@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <form action="{{ route('admin.categories.update', $category) }}" method="POST"
          class="max-w-lg rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <label class="block text-sm font-medium">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-6 flex gap-3">
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-gray-600">Batal</a>
        </div>
    </form>
@endsection