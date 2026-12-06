<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'service_option_id', 'service_type', 'owner_name', 'phone', 'pet_name',
        'pet_type', 'booking_date', 'booking_time', 'check_out', 'weight',
        'pet_count', 'use_courier', 'address', 'notes', 'total_price', 'status',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'check_out'    => 'date',
        'use_courier'  => 'boolean',
    ];

    public function option()
    {
        return $this->belongsTo(ServiceOption::class, 'service_option_id');
    }

    public function whatsappUrl(): string
    {
        $this->loadMissing('option');

        $labels = ['grooming' => 'Grooming', 'vet' => 'Dokter Hewan', 'hotel' => 'Pet Hotel'];
        $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');

        $lines = [
            'Halo Coco Petshop, saya ingin booking.',
            '',
            'Nama pemilik: ' . $this->owner_name,
            'No. WhatsApp: ' . $this->phone,
            'Nama hewan: ' . $this->pet_name . ' (' . $this->pet_type . ')',
            '',
            'Layanan: ' . $labels[$this->service_type],
            'Pilihan: ' . $this->option->name . ($this->option->note ? ' (' . $this->option->note . ')' : ''),
        ];

        if ($this->service_type === 'hotel') {
            $lines[] = 'Check-in: ' . $this->booking_date->format('d-m-Y');
            $lines[] = 'Check-out: ' . $this->check_out->format('d-m-Y');
            $lines[] = 'Jumlah hewan: ' . $this->pet_count;
        } else {
            if ($this->service_type === 'grooming') {
                $lines[] = 'Berat: ' . $this->weight . ' kg';
            }
            $lines[] = 'Tanggal: ' . $this->booking_date->format('d-m-Y') . ($this->booking_time ? ', jam ' . $this->booking_time : '');
        }

        if ($this->notes) {
            $lines[] = 'Keluhan/catatan: ' . $this->notes;
        }

        if ($this->use_courier) {
            $lines[] = 'Layanan antar: Ya';
            $lines[] = 'Alamat: ' . $this->address;
        }

        $lines[] = '';
        $lines[] = ($this->service_type === 'vet' ? 'Estimasi total: mulai ' : 'Estimasi total: ') . $rp($this->total_price);

        return 'https://wa.me/' . config('petshop.wa_number') . '?text=' . rawurlencode(implode("\n", $lines));
    }
}