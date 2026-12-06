<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOption extends Model
{
    // Sesuai tabel service_options milik UAS
    protected $fillable = [
        'service_id', 'name', 'price', 'price_big',
        'normal_price', 'normal_price_big', 'note',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** Bentuk data yang dibaca JavaScript di halaman layanan. */
    public function toCatalog(): array
    {
        return [
            'id'     => $this->id,
            'name'   => $this->name,
            'note'   => $this->note,
            'price'  => $this->price,                       // vet & hotel
            'small'  => $this->price,                       // grooming hewan kecil
            'big'    => $this->price_big ?? $this->price,   // grooming hewan besar
            'normal' => $this->normal_price
                ? ['small' => $this->normal_price, 'big' => $this->normal_price_big ?? $this->normal_price]
                : null,
        ];
    }
}
