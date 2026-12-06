@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-6">

        {{-- BLOK 1: satu layar penuh di desktop (sapaan, kartu, grafik) --}}
                <div class="flex flex-col gap-6 lg:mb-12 lg:h-[calc(100vh-4rem)]">

            {{-- Sapaan + tanggal + kucing --}}
            <div class="shrink-0">
                <style>
                    .sapaan-kata {
                        display: inline-block;
                        opacity: 0;
                        animation: sapaan-muncul 0.6s ease-out forwards;
                    }
                    .sapaan-kata:nth-child(1) { animation-delay: 0.1s; }
                    .sapaan-kata:nth-child(2) { animation-delay: 0.3s; }
                    .sapaan-kata:nth-child(3) { animation-delay: 0.5s; }
                    .sapaan-admin {
                        color: var(--color-primary);
                        transform-origin: 50% 100%;
                        animation:
                            sapaan-muncul 0.6s ease-out 0.5s forwards,
                            sapaan-goyang 3s ease-in-out 1.5s infinite;
                    }
                    .sapaan-tanggal {
                        opacity: 0;
                        animation: sapaan-muncul 0.6s ease-out 0.8s forwards;
                    }
                    @keyframes sapaan-muncul {
                        from { opacity: 0; transform: translateY(14px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    @keyframes sapaan-goyang {
                        0%, 80%, 100% { transform: rotate(0); }
                        85% { transform: rotate(-4deg); }
                        90% { transform: rotate(4deg); }
                        95% { transform: rotate(-3deg); }
                    }
                    @media (prefers-reduced-motion: reduce) {
                        .sapaan-kata, .sapaan-tanggal { animation: none; opacity: 1; }
                    }
                </style>

                <div class="flex items-center gap-3">
                    <h2 class="text-3xl font-bold text-neutral">
                        <span class="sapaan-kata">Selamat</span>
                        <span class="sapaan-kata">datang,</span>
                        <span class="sapaan-kata sapaan-admin">Admin</span>
                    </h2>
                    <img src="{{ asset('images/kucing-diam.gif') }}" alt="" aria-hidden="true"
                         class="-my-4 hidden h-20 w-auto shrink-0 sm:block">
                </div>
                <p class="sapaan-tanggal text-base opacity-70">
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}
                </p>
            </div>

            {{-- Kartu metrik: 4 sejajar di desktop, 2 kolom di layar kecil --}}
            <div class="grid shrink-0 grid-cols-2 gap-4 lg:grid-cols-4">

                <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-primary bg-base-100 px-4 shadow-sm">
                    <div class="stat-figure hidden text-primary 2xl:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    </div>
                    <div class="stat-title whitespace-normal">Booking Masuk Hari Ini</div>
                    <div class="stat-value text-primary" data-count="{{ $stats['booking_hari_ini'] }}">{{ $stats['booking_hari_ini'] }}</div>
                    <div class="stat-desc whitespace-normal">booking baru</div>
                </div>

                <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-secondary bg-base-100 px-4 shadow-sm">
                    <div class="stat-figure hidden text-secondary 2xl:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                    </div>
                    <div class="stat-title whitespace-normal">Hewan Menginap (Pet Hotel)</div>
                    <div class="stat-value text-secondary" data-count="{{ $stats['hewan_menginap'] }}">{{ $stats['hewan_menginap'] }}</div>
                    <div class="stat-desc whitespace-normal">hewan sedang menginap</div>
                </div>

                <div class="stat min-w-0 rounded-box border-e-0 border-t-4 bg-base-100 px-4 shadow-sm {{ $stats['stok_menipis'] > 0 ? 'border-error' : 'border-success' }}">
                    <div class="stat-figure hidden 2xl:block {{ $stats['stok_menipis'] > 0 ? 'text-error' : 'text-success' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                    </div>
                    <div class="stat-title whitespace-normal">Stok Menipis</div>
                    <div class="stat-value {{ $stats['stok_menipis'] > 0 ? 'text-error' : 'text-success' }}" data-count="{{ $stats['stok_menipis'] }}">{{ $stats['stok_menipis'] }}</div>
                    <div class="stat-desc whitespace-normal">{{ $stats['stok_menipis'] > 0 ? 'produk perlu restock' : 'semua stok aman' }}</div>
                </div>

                <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-accent bg-base-100 px-4 shadow-sm">
                    <div class="stat-figure hidden text-accent 2xl:block">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div class="stat-title whitespace-normal">Estimasi Omzet Hari Ini</div>
                    <div class="stat-value whitespace-normal text-2xl text-accent" data-count="{{ (int) $stats['omzet_hari_ini'] }}" data-prefix="Rp ">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
                    <div class="stat-desc whitespace-normal">estimasi sementara</div>
                </div>

            </div>

            {{-- Grafik: mengisi sisa tinggi layar --}}
            <div class="grid grid-cols-1 gap-6 lg:min-h-0 lg:flex-1 lg:grid-cols-3 lg:grid-rows-1">
                <div class="card min-h-0 min-w-0 bg-base-100 shadow-sm lg:col-span-2">
                    <div class="card-body min-h-0">
                        <h2 class="card-title">Tren Booking Bulanan</h2>
                        <div class="relative min-h-64 w-full flex-1 lg:min-h-0">
                            <canvas id="chartBulanan"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card min-h-0 min-w-0 bg-base-100 shadow-sm">
                    <div class="card-body min-h-0">
                        <h2 class="card-title">Distribusi Layanan</h2>
                        <div class="relative min-h-64 w-full flex-1 lg:min-h-0">
                            <canvas id="chartLayanan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- BLOK 2: terlihat setelah di-scroll ke bawah --}}

        {{-- Booking menunggu konfirmasi --}}
        <div>
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="flex items-center gap-2 text-xl font-bold text-neutral">
                    Booking Menunggu Konfirmasi
                    @if ($jumlahMenunggu > 0)
                        <span class="badge badge-warning">{{ $jumlahMenunggu }} booking</span>
                    @endif
                </h2>
                @if ($jumlahMenunggu > 0)
                    <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-sm btn-ghost">Lihat semua</a>
                @endif
            </div>

            @if ($menunggu->isEmpty())
                <div class="rounded-box bg-base-100 p-6 opacity-60 shadow-sm">
                    Tidak ada booking yang menunggu konfirmasi.
                </div>
            @else
                <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
                                       <table class="table text-center">
                        <thead>
                            <tr>
                                <th class="text-center">Pemilik</th>
                                <th class="text-center">Hewan</th>
                                <th class="text-center">Layanan</th>
                                <th class="text-center">Tanggal</th>
                                <th class="w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menunggu as $b)
                                <tr class="hover:bg-base-200">
                                    <td class="font-medium">{{ $b->user?->name ?? '-' }}</td>
                                    <td>{{ $b->pet?->name ?? '-' }}</td>
                                    <td>{{ $b->service?->name ?? '-' }}</td>
                                    <td>{{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-ghost">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Jadwal hari ini dan stok menipis --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            <div class="card min-w-0 bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Jadwal Hari Ini</h2>

                    @if ($jadwalHariIni->isEmpty())
                        <p class="py-4 opacity-60">Tidak ada jadwal hari ini.</p>
                    @else
                        <ul class="divide-y divide-base-300">
                            @foreach ($jadwalHariIni as $b)
                                @php
                                    $hotel = $b->service?->type === 'boarding';
                                    $keluar = $b->check_out_date && $b->check_out_date->isToday() && ! $b->booking_date->isToday();
                                @endphp
                                <li class="flex items-center gap-3 py-3">
                                    <span class="w-16 shrink-0 font-semibold">
                                        @if ($hotel)
                                            Hotel
                                        @elseif ($b->booking_time)
                                            {{ \Illuminate\Support\Str::substr($b->booking_time, 0, 5) }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-medium">{{ $b->pet?->name ?? '-' }}</span>
                                        <span class="block truncate text-sm opacity-70">
                                            {{ $b->service?->name ?? '-' }}@if ($hotel), {{ $keluar ? 'check-out' : 'check-in' }}@endif
                                        </span>
                                    </span>
                                    <span class="badge {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="card min-w-0 bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="card-title">Stok Menipis</h2>
                        @if ($stokMenipis->isNotEmpty())
                            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-ghost">Lihat produk</a>
                        @endif
                    </div>

                    @if ($stokMenipis->isEmpty())
                        <p class="py-4 opacity-60">Semua stok aman.</p>
                    @else
                        <ul class="divide-y divide-base-300">
                            @foreach ($stokMenipis as $p)
                                <li class="flex items-center justify-between gap-3 py-3">
                                    <span class="min-w-0 truncate font-medium">{{ $p->name }}</span>
                                    <span class="shrink-0 font-semibold text-error">sisa {{ $p->stock }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>

    </div>

    <script>
        window.chartBulanan = @json($chartBulanan);
        window.chartLayanan = @json($chartLayanan);
    </script>
@endsection