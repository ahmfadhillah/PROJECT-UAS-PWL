<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    public const SPECIES = [
        'cat'   => 'Kucing',
        'dog'   => 'Anjing',
        'other' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id', 'name', 'species', 'breed', 'age_months', 'medical_notes',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function speciesLabel(): string
    {
        return self::SPECIES[$this->species] ?? $this->species;
    }
}