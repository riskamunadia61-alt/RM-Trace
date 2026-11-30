<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'name',
        'city',
        'country',
        'latitude',
        'longitude',
        'location_type',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    // Relasi ke shipment yang berasal dari lokasi ini
    public function originShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'origin_location_id');
    }

    // Relasi ke shipment yang tujuan akhirnya lokasi ini
    public function destinationShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'destination_location_id');
    }

    // Relasi ke segmen perjalanan yang berangkat dari lokasi ini
    public function originShipmentRoutes(): HasMany
    {
        return $this->hasMany(ShipmentRoute::class, 'origin_location_id');
    }

    // Relasi ke segmen perjalanan yang berakhir di lokasi ini
    public function destinationShipmentRoutes(): HasMany
    {
        return $this->hasMany(ShipmentRoute::class, 'destination_location_id');
    }
}
