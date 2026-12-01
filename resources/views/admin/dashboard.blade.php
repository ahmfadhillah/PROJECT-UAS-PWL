@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Booking Masuk Hari Ini</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['booking_hari_ini'] }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Hewan Menginap (Pet Hotel)</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['hewan_menginap'] }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Stok Menipis</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['stok_menipis'] }}</p>
            <p class="mt-1 text-xs text-gray-400">produk perlu restock</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Estimasi Omzet Hari Ini</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}
            </p>
        </div>

    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-xl bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="mb-4 font-semibold">Tren Booking Bulanan</h2>
            <canvas id="chartBulanan" height="120"></canvas>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-semibold">Distribusi Layanan</h2>
            <canvas id="chartLayanan"></canvas>
        </div>
    </div>

    <script>
        window.chartBulanan = @json($chartBulanan);
        window.chartLayanan = @json($chartLayanan);
    </script>
@endsection