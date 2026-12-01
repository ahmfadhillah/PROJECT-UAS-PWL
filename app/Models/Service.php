<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public const TYPES = [
        'grooming' => 'Grooming',
        'vet'      => 'Dokter Hewan',
        'hotel'    => 'Pet Hotel',
    ];

    protected $fillable = ['type', 'name', 'description', 'price', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}