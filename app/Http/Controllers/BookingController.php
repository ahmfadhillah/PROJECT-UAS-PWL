<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ServiceOption;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'service_type' => ['required', Rule::in(['grooming', 'vet', 'hotel'])],
            'option_id'    => ['required', 'integer'],
            'owner_name'   => ['required', 'string', 'max:100'],
            'phone'        => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'pet_name'     => ['required', 'string', 'max:100'],
            'pet_type'     => ['required', Rule::in(['Kucing', 'Anjing'])],

            'weight'       => ['required_if:service_type,grooming', 'nullable', 'numeric', 'min:0.1', 'max:100'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required_if:service_type,grooming,vet', 'nullable', 'date_format:H:i'],
            'check_out'    => ['required_if:service_type,hotel', 'nullable', 'date', 'after:booking_date'],
            'pet_count'    => ['required_if:service_type,hotel', 'nullable', 'integer', 'min:1', 'max:5'],
            'use_courier'  => ['nullable', 'boolean'],
            'address'      => ['required_if:use_courier,true', 'nullable', 'string', 'max:500'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex'                 => 'Format No. WhatsApp tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh sebelum hari ini.',
            'check_out.after'             => 'Check-out harus setelah check-in.',
            'address.required_if'         => 'Isi alamat pengantaran.',
        ]);

        // Pilihan harus milik layanan yang aktif dan bertipe sama
        $option = ServiceOption::whereHas('service', fn ($q) => $q
            ->where('type', $data['service_type'])
            ->where('is_active', true))
            ->find($data['option_id']);

        if (! $option) {
            throw ValidationException::withMessages(['option_id' => 'Pilihan layanan tidak valid.']);
        }

        $total = $this->hitungTotal($option, $data);

        $booking = Booking::create([
            'service_type'      => $data['service_type'],
            'service_option_id' => $option->id,
            'owner_name'        => $data['owner_name'],
            'phone'             => $data['phone'],
            'pet_name'          => $data['pet_name'],
            'pet_type'          => $data['pet_type'],
            'weight'            => $data['weight'] ?? null,
            'booking_date'      => $data['booking_date'],
            'booking_time'      => $data['booking_time'] ?? null,
            'check_out'         => $data['check_out'] ?? null,
            'pet_count'         => $data['pet_count'] ?? 1,
            'use_courier'       => (bool) ($data['use_courier'] ?? false),
            'address'           => $data['address'] ?? null,
            'notes'             => $data['notes'] ?? null,
            'total_price'       => $total,
        ]);

        return response()->json([
            'id'     => $booking->id,
            'total'  => $total,
            'wa_url' => $this->waUrl($booking, $option),
        ], 201);
    }

    /** Harga dihitung ulang di server, jadi tidak bisa diubah dari browser. */
    private function hitungTotal(ServiceOption $option, array $data): int
    {
        switch ($data['service_type']) {
            case 'grooming':
                $kg    = (float) $data['weight'];
                $besar = $kg >= config('petshop.weight_big');
                $total = $besar ? ($option->price_big ?? $option->price) : $option->price;
                if ($kg > config('petshop.weight_extra_from')) {
                    $total += config('petshop.weight_extra_fee');
                }
                return (int) $total;

            case 'vet':
                return (int) $option->price;

            default: // hotel
                $hari = (int) round(
                    Carbon::parse($data['booking_date'])->startOfDay()
                        ->diffInDays(Carbon::parse($data['check_out'])->startOfDay(), true)
                );
                return $hari * (int) $data['pet_count'] * (int) $option->price;
        }
    }

    private function waUrl(Booking $b, ServiceOption $option): string
    {
        $judul = ['grooming' => 'Grooming', 'vet' => 'Jasa Dokter Hewan', 'hotel' => 'Pet Hotel'][$b->service_type];
        $rp    = fn (int $n) => 'Rp' . number_format($n, 0, ',', '.');

        $baris = [
            "*Booking {$judul}* (#{$b->id})",
            "Nama pemilik: {$b->owner_name}",
            "No. WhatsApp: {$b->phone}",
            "Nama hewan: {$b->pet_name} ({$b->pet_type})",
            "Layanan: {$option->name}",
        ];

        if ($b->service_type === 'grooming') {
            $baris[] = "Berat: {$b->weight} kg";
        }
        if ($b->service_type === 'hotel') {
            $baris[] = 'Check-in: ' . $b->booking_date->format('d/m/Y');
            $baris[] = 'Check-out: ' . $b->check_out->format('d/m/Y');
            $baris[] = "Jumlah hewan: {$b->pet_count}";
        } else {
            $baris[] = 'Jadwal: ' . $b->booking_date->format('d/m/Y') . ' ' . substr($b->booking_time, 0, 5);
        }
        if ($b->notes) {
            $baris[] = "Keluhan: {$b->notes}";
        }
        if ($b->use_courier) {
            $baris[] = "Layanan antar: Ya, alamat {$b->address}";
        }

        $prefix  = $b->service_type === 'vet' ? 'mulai ' : '';
        $baris[] = '';
        $baris[] = "Estimasi: {$prefix}{$rp($b->total_price)}";
        if ($b->pet_type !== 'Kucing') {
            $baris[] = 'Catatan: harga untuk hewan selain kucing dikonfirmasi admin.';
        }

        return 'https://wa.me/' . config('petshop.wa_number') . '?text=' . rawurlencode(implode("\n", $baris));
    }
}