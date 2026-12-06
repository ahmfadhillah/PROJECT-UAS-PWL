@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
          class="max-w-4xl rounded-box bg-base-100 p-8 shadow-sm">
        @csrf

        <h2 class="mb-1 text-3xl font-bold text-neutral">Produk Baru</h2>
        <p class="mb-8 text-lg opacity-70">Isi data produk yang akan dijual di Coco Petshop.</p>

        @include('admin.products._form', ['product' => null])

        <div class="mt-10 flex items-center gap-3">
            <button type="submit" class="btn btn-primary btn-lg px-8">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
@endsection