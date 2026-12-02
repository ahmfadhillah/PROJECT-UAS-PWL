<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'type', 'icon', 'name', 'description', 'price_note', 'price', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function options(): HasMany
    {
        return $this->hasMany(ServiceOption::class)->orderBy('id');
    }
}
