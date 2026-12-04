@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Tinggi dikunci setinggi layar (dikurangi padding) supaya tanpa scroll di desktop --}}
<div class="flex flex-col gap-6 lg:h-[calc(100vh-4rem)]">

    {{-- Sapaan + tanggal --}}
    <div class="shrink-0">
        <h2 class="text-3xl font-bold text-neutral">Selamat datang, Admin</h2>
        <p class="text-base opacity-70">
            {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}
        </p>
    </div>

        {{-- Kartu metrik: 4 sejajar di desktop, 2 kolom di layar kecil --}}
        <div class="grid shrink-0 grid-cols-2 gap-4 lg:grid-cols-4">

            <div class="stat min-w-0 rounded-box bg-base-100 px-4 shadow-sm">
                <div class="stat-figure hidden text-primary 2xl:block">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                </div>
                <div class="stat-title whitespace-normal">Booking Masuk Hari Ini</div>
                <div class="stat-value text-primary">{{ $stats['booking_hari_ini'] }}</div>
                <div class="stat-desc whitespace-normal">booking baru</div>
            </div>

            <div class="stat min-w-0 rounded-box bg-base-100 px-4 shadow-sm">
                <div class="stat-figure hidden text-secondary 2xl:block">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                </div>
                <div class="stat-title whitespace-normal">Hewan Menginap (Pet Hotel)</div>
                <div class="stat-value text-secondary">{{ $stats['hewan_menginap'] }}</div>
                <div class="stat-desc whitespace-normal">hewan sedang menginap</div>
            </div>

            <div class="stat min-w-0 rounded-box bg-base-100 px-4 shadow-sm">
                <div class="stat-figure hidden 2xl:block {{ $stats['stok_menipis'] > 0 ? 'text-error' : 'text-success' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                </div>
                <div class="stat-title whitespace-normal">Stok Menipis</div>
                <div class="stat-value {{ $stats['stok_menipis'] > 0 ? 'text-error' : 'text-success' }}">{{ $stats['stok_menipis'] }}</div>
                <div class="stat-desc whitespace-normal">{{ $stats['stok_menipis'] > 0 ? 'produk perlu restock' : 'semua stok aman' }}</div>
            </div>

            <div class="stat min-w-0 rounded-box bg-base-100 px-4 shadow-sm">
                <div class="stat-figure hidden text-accent 2xl:block">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-9 w-9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="stat-title whitespace-normal">Estimasi Omzet Hari Ini</div>
                <div class="stat-value whitespace-normal text-2xl text-accent">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
                <div class="stat-desc whitespace-normal">estimasi sementara</div>
            </div>

        </div>

        {{-- Grafik: mengisi sisa tinggi layar --}}
        <div class="grid grid-cols-1 gap-6 lg:min-h-0 lg:flex-1 lg:grid-cols-3 lg:grid-rows-1">
            <div class="card min-h-0 min-w-0 bg-base-100 shadow-sm lg:col-span-2">
                <div class="card-body min-h-0">
                    <h2 class="card-title">Tren Booking Bulanan</h2>
                    <div class="relative min-h-64 w-full min-h-0 flex-1">
                        <canvas id="chartBulanan"></canvas>
                    </div>
                </div>
            </div>

            <div class="card min-h-0 min-w-0 bg-base-100 shadow-sm">
                <div class="card-body min-h-0">
                    <h2 class="card-title">Distribusi Layanan</h2>
                    <div class="relative min-h-64 w-full min-h-0 flex-1">
                        <canvas id="chartLayanan"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        window.chartBulanan = @json($chartBulanan);
        window.chartLayanan = @json($chartLayanan);
    </script>
@endsection