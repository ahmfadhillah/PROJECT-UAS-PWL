@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
          class="max-w-4xl rounded-box bg-base-100 p-5 sm:p-8 shadow-sm">
        @csrf

        <h2 class="mb-1 text-2xl font-bold text-neutral sm:text-3xl">Produk Baru</h2>
        <p class="mb-6 text-base opacity-70 sm:mb-8 sm:text-lg">Isi data produk yang akan dijual di Coco Petshop.</p>

        @include('admin.products._form', ['product' => null])

        <div class="mt-8 flex flex-wrap items-center gap-3 sm:mt-10">
            <button type="submit" class="btn btn-primary btn-lg px-8">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
@endsection