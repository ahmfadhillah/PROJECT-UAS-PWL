<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pet;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'message' => 'Silakan masuk (login) terlebih dahulu untuk melakukan booking layanan.',
                'login_url' => route('login'),
            ], 401);
        }

        $data = $request->validate([
            'service_type' => ['required', Rule::in(['grooming', 'vet', 'hotel'])],
            'option_id' => ['required', 'integer'],
            'owner_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'pet_name' => ['required', 'string', 'max:100'],
            'pet_type' => ['required', Rule::in(['Kucing', 'Anjing'])],

            'weight' => ['required_if:service_type,grooming', 'nullable', 'numeric', 'min:0.1', 'max:100'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required_if:service_type,grooming,vet', 'nullable', 'date_format:H:i'],
            'check_out' => ['required_if:service_type,hotel', 'nullable', 'date', 'after:booking_date'],
            'pet_count' => ['required_if:service_type,hotel', 'nullable', 'integer', 'min:1', 'max:5'],
            'use_courier' => ['nullable', 'boolean'],
            'address' => ['required_if:use_courier,true', 'nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Format No. WhatsApp tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh sebelum hari ini.',
            'check_out.after' => 'Check-out harus setelah check-in.',
            'address.required_if' => 'Isi alamat pengantaran.',
        ]);

        $dbType = match ($data['service_type']) {
            'grooming' => 'grooming',
            'vet' => 'clinic',
            'hotel' => 'boarding',
        };

        $service = Service::where('is_active', true)
            ->where('type', $dbType)
            ->find($data['option_id']);

        if (! $service) {
            throw ValidationException::withMessages(['option_id' => 'Pilihan layanan tidak valid.']);
        }

        $basePrice = (int) round((float) $service->price);
        $total = $this->hitungTotal($basePrice, $data);

        $nights = null;
        if ($data['service_type'] === 'hotel' && ! empty($data['check_out'])) {
            $nights = (int) round(
                Carbon::parse($data['booking_date'])->startOfDay()
                    ->diffInDays(Carbon::parse($data['check_out'])->startOfDay(), true)
            );
        }

        $species = $data['pet_type'] === 'Anjing' ? 'dog' : 'cat';
        $pet = Pet::firstOrCreate([
            'user_id' => $user->id,
            'name' => $data['pet_name'],
            'species' => $species,
        ]);

        $catatan = array_filter([
            "WA: {$data['phone']}",
            ! empty($data['weight']) ? "Berat: {$data['weight']} kg" : null,
            ($data['service_type'] === 'hotel' && ! empty($data['pet_count'])) ? "Jumlah hewan: {$data['pet_count']}" : null,
            ! empty($data['use_courier']) ? 'Antar kurir: ' . ($data['address'] ?? '-') : null,
            $data['notes'] ?? null,
        ]);

        do {
            $kode = 'BK-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (Booking::where('booking_code', $kode)->exists());

        $booking = Booking::create([
            'booking_code' => $kode,
            'user_id' => $user->id,
            'pet_id' => $pet->id,
            'service_id' => $service->id,
            'booking_date' => $data['booking_date'],
            'booking_time' => $data['booking_time'] ?? null,
            'check_out_date' => $data['check_out'] ?? null,
            'nights' => $nights,
            'total_price' => $total,
            'status' => 'pending',
            'notes' => implode(' | ', $catatan),
        ]);

        return response()->json([
            'id' => $booking->id,
            'booking_code' => $booking->booking_code,
            'total' => $total,
            'wa_url' => $this->waUrl($booking->booking_code, $service->name, $data, $total),
        ], 201);
    }

    /**
     * Harga dihitung ulang di server, jadi tidak bisa diubah dari browser.
     *
     * @param  array<string, mixed>  $data
     */
    private function hitungTotal(int $price, array $data): int
    {
        $weightExtraFrom = (float) config('petshop.weight_extra_from', 5);
        $weightExtraFee = (int) config('petshop.weight_extra_fee', 10000);

        switch ($data['service_type']) {
            case 'grooming':
                $kg = (float) $data['weight'];
                $total = $price;
                if ($kg > $weightExtraFrom) {
                    $total += $weightExtraFee;
                }

                return (int) $total;

            case 'vet':
                return $price;

            default: // hotel
                $hari = (int) round(
                    Carbon::parse($data['booking_date'])->startOfDay()
                        ->diffInDays(Carbon::parse($data['check_out'])->startOfDay(), true)
                );

                return $hari * (int) $data['pet_count'] * $price;
        }
    }

    /**
     * Susun tautan WhatsApp konfirmasi booking.
     *
     * @param  array<string, mixed>  $data
     */
    private function waUrl(string $kodeBooking, string $namaLayanan, array $data, int $total): string
    {
        $judul = ['grooming' => 'Grooming', 'vet' => 'Jasa Dokter Hewan', 'hotel' => 'Pet Hotel'][$data['service_type']];
        $rp = fn (int $n) => 'Rp' . number_format($n, 0, ',', '.');

        $baris = [
            "*Booking {$judul}* ({$kodeBooking})",
            "Nama pemilik: {$data['owner_name']}",
            "No. WhatsApp: {$data['phone']}",
            "Nama hewan: {$data['pet_name']} ({$data['pet_type']})",
            "Layanan: {$namaLayanan}",
        ];

        if ($data['service_type'] === 'grooming') {
            $baris[] = "Berat: {$data['weight']} kg";
        }
        if ($data['service_type'] === 'hotel') {
            $baris[] = 'Check-in: ' . Carbon::parse($data['booking_date'])->format('d/m/Y');
            $baris[] = 'Check-out: ' . Carbon::parse($data['check_out'])->format('d/m/Y');
            $baris[] = "Jumlah hewan: {$data['pet_count']}";
        } else {
            $baris[] = 'Jadwal: ' . Carbon::parse($data['booking_date'])->format('d/m/Y') . ' ' . substr((string) ($data['booking_time'] ?? ''), 0, 5);
        }
        if (! empty($data['notes'])) {
            $baris[] = "Keluhan: {$data['notes']}";
        }
        if (! empty($data['use_courier'])) {
            $baris[] = "Layanan antar: Ya, alamat {$data['address']}";
        }

        $prefix = $data['service_type'] === 'vet' ? 'mulai ' : '';
        $baris[] = '';
        $baris[] = "Estimasi: {$prefix}{$rp($total)}";
        if ($data['pet_type'] !== 'Kucing') {
            $baris[] = 'Catatan: harga untuk hewan selain kucing dikonfirmasi admin.';
        }

        $waNumber = config('petshop.wa_number', '6281515382222');

        return 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(implode("\n", $baris));
    }
}