@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
    <form action="{{ route('admin.services.store') }}" method="POST"
          class="max-w-4xl rounded-box bg-base-100 p-8 shadow-sm">
        @csrf

        <h2 class="mb-1 text-3xl font-bold text-neutral">Layanan Baru</h2>
        <p class="mb-8 text-lg opacity-70">Isi data layanan Grooming, Dokter Hewan, atau Pet Hotel.</p>

        @include('admin.services._form', ['service' => null])

        <div class="mt-10 flex items-center gap-3">
            <button type="submit" class="btn btn-primary btn-lg px-8">Simpan</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
@endsection