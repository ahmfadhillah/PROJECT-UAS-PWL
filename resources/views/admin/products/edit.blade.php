@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
          class="max-w-4xl rounded-box bg-base-100 p-8 shadow-sm">
        @csrf
        @method('PUT')

        <h2 class="mb-1 text-3xl font-bold text-neutral">Edit Produk</h2>
        <p class="mb-8 text-lg opacity-70">Ubah data produk, lalu simpan perubahan.</p>

        @include('admin.products._form')

        <div class="mt-10 flex items-center gap-3">
            <button type="submit" class="btn btn-primary btn-lg px-8">Simpan Perubahan</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
@endsection