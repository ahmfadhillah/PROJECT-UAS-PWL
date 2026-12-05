<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Booking yang dibatalkan tidak dihitung di semua angka dashboard
        $aktif = fn () => Booking::query()->where('status', '!=', 'cancelled');

        $stats = [
            // Booking yang tanggalnya hari ini
            'booking_hari_ini' => $aktif()->whereDate('booking_date', $today)->count(),

            // Pet Hotel yang sedang berlangsung dan tanggalnya mencakup hari ini
            'hewan_menginap' => Booking::query()
                ->where('status', 'in_progress')
                ->whereDate('booking_date', '<=', $today)
                ->whereDate('check_out_date', '>=', $today)
                ->whereHas('service', fn ($q) => $q->where('type', 'boarding'))
                ->count(),

            'stok_menipis' => Product::whereColumn('stock', '<=', 'min_stock')->count(),

            // TODO: belum memperhitungkan status pembayaran (tabel bookings belum punya kolomnya)
            'omzet_hari_ini' => (float) $aktif()->whereDate('booking_date', $today)->sum('total_price'),
        ];

        // Tren booking per bulan, tahun ini
        $perBulan = $aktif()
            ->whereYear('booking_date', $today->year)
            ->selectRaw('MONTH(booking_date) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $chartBulanan = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'data'   => collect(range(1, 12))->map(fn ($b) => (int) ($perBulan[$b] ?? 0))->all(),
        ];

        // Distribusi booking per jenis layanan, tahun ini
        $perJenis = $aktif()
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->whereYear('bookings.booking_date', $today->year)
            ->selectRaw('services.type as jenis, COUNT(*) as total')
            ->groupBy('services.type')
            ->pluck('total', 'jenis');

        $chartLayanan = [
            'labels' => array_values(Service::TYPES),
            'data'   => collect(array_keys(Service::TYPES))->map(fn ($k) => (int) ($perJenis[$k] ?? 0))->all(),
        ];

        return view('admin.dashboard', compact('stats', 'chartBulanan', 'chartLayanan'));
    }
}