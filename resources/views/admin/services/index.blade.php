@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
    <style>
        .tabel-layanan { width: 100%; font-size: 0.9rem; }
        .tabel-layanan th,
        .tabel-layanan td { padding: 0.55rem 0.6rem; text-align: center; vertical-align: middle; }
        .tabel-layanan th { font-size: 0.95rem; }
        .tabel-layanan .nowrap { white-space: nowrap; }
        .tabel-layanan td.harga { text-align: left; padding-left: 1rem; font-variant-numeric: tabular-nums; }
        .tabel-layanan td.satuan { text-align: center; opacity: 0.7; }
        .tabel-layanan .badge { height: 1.5rem; padding: 0 0.6rem; font-size: 0.8rem; white-space: nowrap; }
        .tabel-layanan .btn { height: 1.75rem; min-height: 1.75rem; padding: 0 0.6rem; font-size: 0.8rem; }
        .tabel-layanan .aksi { display: flex; align-items: center; justify-content: center; gap: 0.25rem; }
    </style>

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral sm:text-4xl">Daftar Layanan</h2>
            <p class="mt-0.5 text-base opacity-70 sm:mt-1 sm:text-xl">{{ $services->count() }} layanan</p>
        </div>

        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-md sm:btn-lg w-full sm:w-auto gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Layanan
        </a>
    </div>

    {{-- Filter jenis layanan --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.services.index') }}"
           class="btn {{ request('type') ? 'btn-outline btn-neutral' : 'btn-neutral' }}">Semua</a>
        @foreach (\App\Models\Service::TYPES as $key => $label)
            <a href="{{ route('admin.services.index', ['type' => $key]) }}"
               class="btn {{ request('type') === $key ? 'btn-neutral' : 'btn-outline btn-neutral' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table tabel-layanan">
            <thead>
                <tr>
                    <th style="width: 3rem;">No</th>
                    <th>Jenis</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $loop->iteration }}</td>
                        <td class="nowrap">
                            <span class="badge badge-secondary">{{ $service->typeLabel() }}</span>
                        </td>
                        <td class="min-w-44 font-medium">{{ $service->name }}</td>
                        <td class="nowrap harga">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="nowrap satuan">{{ $service->price_unit }}</td>
                        <td class="nowrap">
                            @if ($service->duration_minutes)
                                {{ $service->duration_minutes }} menit
                            @else
                                <span class="opacity-40">-</span>
                            @endif
                        </td>
                        <td class="nowrap">
                            @if ($service->is_active)
                                <span class="badge badge-success font-semibold text-white">Aktif</span>
                            @else
                                <span class="badge badge-ghost font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-ghost">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                      onsubmit="event.preventDefault(); konfirmasiHapus(this, @js($service->name))">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-error btn-outline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center opacity-50">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection