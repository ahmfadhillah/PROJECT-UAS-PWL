@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <form action="{{ route('admin.categories.update', $category) }}" method="POST"
          class="card max-w-lg bg-base-100 shadow-sm">
        @csrf
        @method('PUT')
        <div class="card-body">
            <label class="form-control w-full">
                <span class="label-text mb-1 font-medium">Nama Kategori</span>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                       class="input input-bordered w-full @error('name') input-error @enderror">
                @error('name')
                    <span class="mt-1 text-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <div class="card-actions mt-4">
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </div>
    </form>
@endsection