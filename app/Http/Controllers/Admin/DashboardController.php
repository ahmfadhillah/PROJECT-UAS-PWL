<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
{
    // Data contoh. Nanti diganti query ke database.
    $stats = [
        'booking_hari_ini' => 12,
        'hewan_menginap'   => 5,
        'stok_menipis' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
        'omzet_hari_ini'   => 2450000,
    ];

    $chartBulanan = [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        'data'   => [45, 52, 48, 61, 70, 66, 80, 75, 88, 92, 85, 100],
    ];

    $chartLayanan = [
        'labels' => ['Grooming', 'Dokter Hewan', 'Pet Hotel'],
        'data'   => [120, 85, 60],
    ];

    return view('admin.dashboard', compact('stats', 'chartBulanan', 'chartLayanan'));
}
}