@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
    <style>
        @media print {
            @page { size: A4 portrait; margin: 12mm; }

            /* Sembunyikan sidebar dan navbar saat dicetak */
            .drawer-side, .navbar { display: none !important; }
            body { background: #fff !important; }
            main { padding: 0 !important; }
            .shadow-sm { box-shadow: none !important; }

            /* Pertahankan warna header tabel di kertas */
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

            /* Tabel: jangan dipotong, sudut kotak, huruf lebih kecil */
            .overflow-x-auto { overflow: visible !important; }
            .rounded-box { border-radius: 0 !important; }
            table { width: 100% !important; font-size: 11px !important; }
            table th, table td { padding: 6px 8px !important; }
            thead { display: table-header-group; }
            tr { break-inside: avoid; page-break-inside: avoid; }

            /* Kartu ringkasan: tetap 4 sejajar di kertas */
            .grid.grid-cols-2 { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; }
            .stat-value { font-size: 1.25rem !important; }
        }

        /* Judul kolom semua tabel Laporan rata tengah (layar dan cetak) */
        table thead th { text-align: center !important; }
    </style>

    {{-- Judul untuk layar --}}
    <div class="mb-5 print:hidden">
        <h2 class="text-2xl font-bold text-neutral sm:text-4xl">Laporan Booking</h2>
        <p class="mt-0.5 text-base opacity-70 sm:mt-1 sm:text-xl">Rekap booking dan omzet per periode</p>
    </div>

    {{-- Judul untuk kertas (hanya muncul saat dicetak) --}}
    <div class="mb-6 hidden print:block">
        <h2 class="text-3xl font-bold">Coco Petshop Kediri</h2>
        <p class="text-xl font-semibold">Laporan Booking</p>
    </div>

    {{-- Filter periode --}}
    <form method="GET" action="{{ route('admin.reports.index') }}"
          class="mb-5 flex flex-wrap items-end gap-3 print:hidden">
        <div>
            <label class="mb-1 block text-base font-semibold">Dari tanggal</label>
            <input type="date" name="from" value="{{ $from->toDateString() }}" class="input input-lg text-lg">
        </div>
        <div>
            <label class="mb-1 block text-base font-semibold">Sampai tanggal</label>
            <input type="date" name="to" value="{{ $to->toDateString() }}" class="input input-lg text-lg">
        </div>
        <button class="btn btn-primary btn-lg">Tampilkan</button>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline btn-neutral btn-lg bg-base-100">Bulan ini</a>
        <button type="button" onclick="window.print()" class="btn btn-neutral btn-lg gap-2 sm:ml-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
            </svg>
            Cetak
        </button>
    </form>

    @if ($error)
        <div role="alert" class="alert alert-warning mb-5 text-base print:hidden">
            <span>{{ $error }}</span>
        </div>
    @endif

    {{-- Periode yang ditampilkan --}}
    <p class="mb-4 text-xl">
        Periode:
        <span class="font-bold text-neutral">
            {{ $from->locale('id')->translatedFormat('j F Y') }} - {{ $to->locale('id')->translatedFormat('j F Y') }}
        </span>
    </p>

    {{-- Ringkasan --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-primary bg-base-100 px-4 shadow-sm">
            <div class="stat-title whitespace-normal">Total Booking</div>
            <div class="stat-value text-primary">{{ $ringkasan['total'] }}</div>
            <div class="stat-desc whitespace-normal">semua status</div>
        </div>
        <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-success bg-base-100 px-4 shadow-sm">
            <div class="stat-title whitespace-normal">Booking Selesai</div>
            <div class="stat-value text-success">{{ $ringkasan['selesai'] }}</div>
            <div class="stat-desc whitespace-normal">sudah terlayani</div>
        </div>
        <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-error bg-base-100 px-4 shadow-sm">
            <div class="stat-title whitespace-normal">Booking Dibatalkan</div>
            <div class="stat-value text-error">{{ $ringkasan['dibatalkan'] }}</div>
            <div class="stat-desc whitespace-normal">tidak dihitung omzet</div>
        </div>
        <div class="stat min-w-0 rounded-box border-e-0 border-t-4 border-accent bg-base-100 px-4 shadow-sm">
            <div class="stat-title whitespace-normal">Omzet</div>
            <div class="stat-value whitespace-normal text-2xl text-accent">Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</div>
            <div class="stat-desc whitespace-normal">dari booking selesai</div>
        </div>
    </div>

    {{-- Rekap per jenis layanan --}}
    <h3 class="mb-3 text-2xl font-bold text-neutral">Rekap per Jenis Layanan</h3>
    <div class="mb-8 overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table tabel-produk">
            <thead>
                <tr>
                    <th>Jenis Layanan</th>
                    <th class="text-right">Jumlah Booking</th>
                    <th class="text-right">Selesai</th>
                    <th class="text-right">Omzet</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekap as $baris)
                    <tr>
                        <td class="font-semibold">{{ $baris['label'] }}</td>
                        <td class="text-right">{{ $baris['total'] }}</td>
                        <td class="text-right">{{ $baris['selesai'] }}</td>
                        <td class="text-right">Rp {{ number_format($baris['omzet'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="font-bold">
                    <td>Total</td>
                    <td class="text-right">{{ $rekap->sum('total') }}</td>
                    <td class="text-right">{{ $rekap->sum('selesai') }}</td>
                    <td class="text-right">Rp {{ number_format($rekap->sum('omzet'), 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Rincian booking --}}
    <h3 class="mb-3 text-2xl font-bold text-neutral">Rincian Booking</h3>
    <div class="overflow-x-auto rounded-box bg-base-100 shadow-sm">
        <table class="table tabel-produk">
            <thead>
                <tr>
                    <th class="w-16">No</th>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pemilik</th>
                    <th>Hewan</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="opacity-60">{{ $loop->iteration }}</td>
                        <td class="font-semibold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->booking_date->locale('id')->translatedFormat('j M Y') }}</td>
                        <td>{{ $booking->user?->name ?? '-' }}</td>
                        <td>{{ $booking->pet?->name ?? '-' }}</td>
                        <td>{{ $booking->service?->name ?? '-' }}</td>
                        <td>{{ $booking->statusLabel() }}</td>
                        <td class="text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center opacity-50">Tidak ada booking pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="mt-4 text-sm opacity-70">
        Omzet dihitung dari booking berstatus Selesai. Booking yang menunggu, berlangsung, atau dibatalkan tidak dihitung sebagai omzet.
    </p>
@endsection