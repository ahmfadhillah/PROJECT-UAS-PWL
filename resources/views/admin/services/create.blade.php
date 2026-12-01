@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
    <form action="{{ route('admin.services.store') }}" method="POST"
          class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @include('admin.services._form', ['service' => null])

        <div class="flex gap-3 pt-2">
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Simpan</button>
            <a href="{{ route('admin.services.index') }}" class="px-4 py-2 text-gray-600">Batal</a>
        </div>
    </form>
@endsection