@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-bold text-neutral">Daftar Layanan</h2>
            <p class="mt-1 text-xl opacity-70">{{ $services->count() }} layanan</p>
        </div>

        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-lg gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Layanan
        </a>
    </div>

    {{-- Filter jenis layanan --}}
    <div class="mb-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.services.index') }}"
           class="btn {{ request('type') ? 'btn-outline btn-neutral' : 'btn-neutral' }}">Semua</a>
        @foreach (\App\Models\Service::TYPES as $key => $label)
            <a href="{{ route('admin.services.index', ['type' => $key]) }}"
               class="btn {{ request('type') === $key ? 'btn-neutral' : 'btn-outline btn-neutral' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table">
            <thead>
                <tr>
                    <th class="w-16">No</th>
                    <th>Jenis</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge badge-secondary badge-lg">{{ $service->typeLabel() }}</span>
                        </td>
                        <td class="font-medium">{{ $service->name }}</td>
                        <td>
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                            <span class="opacity-60">/ {{ $service->price_unit }}</span>
                        </td>
                        <td>
                            @if ($service->duration_minutes)
                                {{ $service->duration_minutes }} menit
                            @else
                                <span class="opacity-40">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($service->is_active)
                                <span class="badge badge-success badge-lg font-semibold text-white">Aktif</span>
                            @else
                                <span class="badge badge-ghost badge-lg font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-ghost">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                      onsubmit="event.preventDefault(); konfirmasiHapus(this, @js($service->name))">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error btn-outline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center opacity-50">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection