<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    // Status mengikuti enum di migration bookings
    public const STATUSES = [
        'pending'     => 'Menunggu',
        'confirmed'   => 'Dikonfirmasi',
        'in_progress' => 'Berlangsung',
        'completed'   => 'Selesai',
        'cancelled'   => 'Dibatalkan',
    ];

    protected $fillable = [
        'booking_code', 'user_id', 'pet_id', 'service_id',
        'booking_date', 'booking_time', 'check_out_date', 'nights',
        'total_price', 'status', 'notes',
    ];

    protected $casts = [
        'booking_date'   => 'date',
        'check_out_date' => 'date',
        'total_price'    => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // Warna badge daisyUI untuk tiap status
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending'     => 'badge-warning',
            'confirmed'   => 'badge-info',
            'in_progress' => 'badge-secondary',
            'completed'   => 'badge-success',
            'cancelled'   => 'badge-error',
            default       => 'badge-ghost',
        };
    }
}