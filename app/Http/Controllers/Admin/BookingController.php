<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::query()
            ->with(['user', 'pet', 'service'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'), function ($q) use ($request) {
                $q->whereHas('service', fn ($s) => $s->where('type', $request->type));
            })
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = $request->q;
                $q->where(function ($w) use ($kata) {
                    $w->where('booking_code', 'like', "%{$kata}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$kata}%"))
                      ->orWhereHas('pet', fn ($p) => $p->where('name', 'like', "%{$kata}%"));
                });
            })
            ->latest('booking_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Jumlah booking per status, untuk label pada tombol filter
        $jumlahStatus = Booking::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.bookings.index', compact('bookings', 'jumlahStatus'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'pet', 'service']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Booking::STATUSES))],
        ]);

        $booking->update(['status' => $data['status']]);

        return back()->with('success', 'Status booking berhasil diubah menjadi ' . $booking->statusLabel() . '.');
    }
}