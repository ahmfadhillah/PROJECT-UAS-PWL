<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Jenis layanan mengikuti migration Fadil: grooming, boarding, clinic
    public const TYPES = [
        'grooming' => 'Grooming',
        'clinic'   => 'Dokter Hewan',
        'boarding' => 'Pet Hotel',
    ];

    protected $fillable = [
        'type',
        'name',
        'description',
        'price',
        'price_unit',
        'duration_minutes',
        'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}