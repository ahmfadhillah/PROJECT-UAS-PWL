@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
          class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @include('admin.products._form', ['product' => null])

        <div class="flex gap-3 pt-2">
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-gray-600">Batal</a>
        </div>
    </form>
@endsection