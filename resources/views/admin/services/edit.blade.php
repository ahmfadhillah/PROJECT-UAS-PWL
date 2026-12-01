@extends('layouts.admin')

@section('title', 'Edit Layanan')

@section('content')
    <form action="{{ route('admin.services.update', $service) }}" method="POST"
          class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.services._form')

        <div class="flex gap-3 pt-2">
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('admin.services.index') }}" class="px-4 py-2 text-gray-600">Batal</a>
        </div>
    </form>
@endsection