@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
          class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.products._form')

        <div class="flex gap-3 pt-2">
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-gray-600">Batal</a>
        </div>
    </form>
@endsection