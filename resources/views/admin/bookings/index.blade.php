@extends('layouts.admin')

@section('title', 'Booking')

@section('content')
    <style>
        table.tabel-booking thead th { text-align: center !important; }
    </style>

    <div class="mb-5">
        <h2 class="text-2xl font-bold text-neutral sm:text-4xl">Daftar Booking</h2>
        <p class="mt-0.5 text-base opacity-70 sm:mt-1 sm:text-xl">{{ $bookings->total() }} booking</p>
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="mb-5 flex flex-wrap gap-2">
        @if (request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
        @if (request('type')) <input type="hidden" name="type" value="{{ request('type') }}"> @endif
        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Cari kode booking, nama pemilik, atau nama hewan"
               class="input input-lg w-full max-w-xl text-lg">
        <button class="btn btn-primary btn-lg">Cari</button>
        @if (request('q'))
            <a href="{{ route('admin.bookings.index', request()->except(['q', 'page'])) }}" class="btn btn-ghost btn-lg">Hapus pencarian</a>
        @endif
    </form>

    {{-- Filter + kucing (kucing duduk di atas tabel, sisi kanan) --}}
    <div class="relative">
        {{-- Filter status --}}
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <span class="mr-1 font-semibold">Status:</span>
            <a href="{{ route('admin.bookings.index', request()->except(['status', 'page'])) }}"
               class="btn btn-sm {{ request('status') ? 'btn-outline btn-neutral' : 'btn-neutral' }}">Semua</a>
            @foreach (\App\Models\Booking::STATUSES as $key => $label)
                <a href="{{ route('admin.bookings.index', array_merge(request()->except(['status', 'page']), ['status' => $key])) }}"
                   class="btn btn-sm {{ request('status') === $key ? 'btn-neutral' : 'btn-outline btn-neutral' }}">
                    {{ $label }} ({{ $jumlahStatus[$key] ?? 0 }})
                </a>
            @endforeach
        </div>

        {{-- Filter jenis layanan --}}
        <div class="mb-5 flex flex-wrap items-center gap-2">
            <span class="mr-1 font-semibold">Layanan:</span>
            <a href="{{ route('admin.bookings.index', request()->except(['type', 'page'])) }}"
               class="btn btn-sm {{ request('type') ? 'btn-outline btn-neutral' : 'btn-neutral' }}">Semua</a>
            @foreach (\App\Models\Service::TYPES as $key => $label)
                <a href="{{ route('admin.bookings.index', array_merge(request()->except(['type', 'page']), ['type' => $key])) }}"
                   class="btn btn-sm {{ request('type') === $key ? 'btn-neutral' : 'btn-outline btn-neutral' }}">{{ $label }}</a>
            @endforeach
        </div>

        
    </div>

    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table table-sm tabel-produk tabel-booking text-sm">
            <thead>
                <tr>
                    <th class="w-12">No</th>
                    <th class="whitespace-nowrap">Kode</th>
                    <th>Pemilik</th>
                    <th>Hewan</th>
                    <th>Layanan</th>
                    <th class="whitespace-nowrap">Tanggal</th>
                    <th class="whitespace-nowrap">Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $bookings->firstItem() + $loop->index }}</td>
                        <td class="whitespace-nowrap font-semibold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user?->name ?? '-' }}</td>
                        <td>
                            {{ $booking->pet?->name ?? '-' }}
                            @if ($booking->pet)
                                <span class="block text-xs opacity-60">{{ $booking->pet->speciesLabel() }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $booking->service?->name ?? '-' }}
                            @if ($booking->service)
                                <span class="block text-xs opacity-60">{{ $booking->service->typeLabel() }}</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $booking->booking_date->locale('id')->translatedFormat('j M Y') }}
                            @if ($booking->check_out_date)
                                <span class="block text-xs opacity-60">
                                    s/d {{ $booking->check_out_date->locale('id')->translatedFormat('j M Y') }}
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge badge-sm {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-xs btn-ghost">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center opacity-50">Belum ada booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $bookings->links() }}
    </div>
@endsection