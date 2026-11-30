<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShipmentScenario extends Model
{
    protected $fillable = [
        'code',
        'name',
        'route',
        'delay_threshold_hours',
        'primary_exception',
        'kpi_name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'delay_threshold_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke daftar pengiriman
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
