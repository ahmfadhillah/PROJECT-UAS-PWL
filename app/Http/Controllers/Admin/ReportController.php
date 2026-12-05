<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Bawaan: bulan ini
        $from = Carbon::now()->startOfMonth();
        $to   = Carbon::now()->endOfMonth();
        $error = null;

        $validator = Validator::make($request->all(), [
            'from' => 'nullable|date',
            'to'   => 'nullable|date|after_or_equal:from',
        ]);

        if ($validator->fails()) {
            $error = 'Tanggal tidak valid. "Sampai tanggal" tidak boleh lebih awal dari "Dari tanggal". Ditampilkan: bulan ini.';
        } else {
            if ($request->filled('from')) {
                $from = Carbon::parse($request->from)->startOfDay();
            }
            if ($request->filled('to')) {
                $to = Carbon::parse($request->to)->endOfDay();
            }
        }

        $bookings = Booking::query()
            ->with(['user', 'pet', 'service'])
            ->whereBetween('booking_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('booking_date')
            ->orderBy('id')
            ->get();

        // Omzet hanya dari booking yang sudah selesai
        $selesai = $bookings->where('status', 'completed');

        $ringkasan = [
            'total'      => $bookings->count(),
            'selesai'    => $selesai->count(),
            'dibatalkan' => $bookings->where('status', 'cancelled')->count(),
            'omzet'      => (float) $selesai->sum('total_price'),
        ];

        // Rekap per jenis layanan
        $perJenis = $bookings->groupBy(fn ($b) => $b->service?->type);

        $rekap = collect(Service::TYPES)->map(function ($label, $key) use ($perJenis) {
            $kelompok = $perJenis->get($key, collect());
            $selesaiJenis = $kelompok->where('status', 'completed');

            return [
                'label'   => $label,
                'total'   => $kelompok->count(),
                'selesai' => $selesaiJenis->count(),
                'omzet'   => (float) $selesaiJenis->sum('total_price'),
            ];
        })->values();

        return view('admin.reports.index', [
            'from'      => $from,
            'to'        => $to,
            'ringkasan' => $ringkasan,
            'rekap'     => $rekap,
            'bookings'  => $bookings,
            'error'     => $error,
        ]);
    }
}