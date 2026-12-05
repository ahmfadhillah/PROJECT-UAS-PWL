@extends('layouts.admin')

@section('title', 'Booking')

@section('content')
    <div class="mb-5">
        <h2 class="text-4xl font-bold text-neutral">Daftar Booking</h2>
        <p class="mt-1 text-xl opacity-70">{{ $bookings->total() }} booking</p>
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

    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table tabel-produk">
            <thead>
                <tr>
                    <th class="w-16">No</th>
                    <th>Kode</th>
                    <th>Pemilik</th>
                    <th>Hewan</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-base-200">
                        <td class="opacity-60">{{ $bookings->firstItem() + $loop->index }}</td>
                        <td class="font-semibold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user?->name ?? '-' }}</td>
                        <td>
                            {{ $booking->pet?->name ?? '-' }}
                            @if ($booking->pet)
                                <span class="block text-sm opacity-60">{{ $booking->pet->speciesLabel() }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $booking->service?->name ?? '-' }}
                            @if ($booking->service)
                                <span class="block text-sm opacity-60">{{ $booking->service->typeLabel() }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $booking->booking_date->locale('id')->translatedFormat('j M Y') }}
                            @if ($booking->check_out_date)
                                <span class="block text-sm opacity-60">
                                    s/d {{ $booking->check_out_date->locale('id')->translatedFormat('j M Y') }}
                                </span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-ghost">Detail</a>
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