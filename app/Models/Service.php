<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public const TYPES = [
        'grooming' => 'Grooming',
        'clinic' => 'Dokter Hewan',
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

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function defaultIcon(): string
    {
        return match ($this->type) {
            'grooming' => '✂️',
            'clinic' => '🩺',
            'boarding' => '🏨',
            default => '🐾',
        };
    }
}
