<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentRoute extends Model
{
    /**
     * Moda transportasi yang tersedia.
     */
    public const TRANSPORT_MODES = [
        'ROAD',
        'SEA',
        'AIR',
    ];

    /**
     * Status setiap segmen perjalanan.
     */
    public const STATUSES = [
        'PENDING',
        'IN_TRANSIT',
        'COMPLETED',
        'CANCELLED',
    ];

    /**
     * Kolom yang boleh diisi melalui Eloquent.
     */
    protected $fillable = [
        'shipment_id',
        'sequence',
        'transport_mode',
        'origin_location_id',
        'destination_location_id',
        'is_recipient_destination',
        'route_geometry',
        'distance_km',
        'estimated_duration_minutes',
        'status',
        'estimated_departure',
        'actual_departure',
        'estimated_arrival',
        'actual_arrival',
    ];

    /**
     * Mengatur tipe data setiap kolom.
     */
    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'is_recipient_destination' => 'boolean',
            'route_geometry' => 'array',
            'distance_km' => 'decimal:2',
            'estimated_duration_minutes' => 'integer',
            'estimated_departure' => 'datetime',
            'actual_departure' => 'datetime',
            'estimated_arrival' => 'datetime',
            'actual_arrival' => 'datetime',
        ];
    }

    /**
     * Relasi ke shipment utama.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    /**
     * Relasi ke lokasi awal segmen.
     */
    public function originLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    /**
     * Relasi ke lokasi tujuan segmen.
     * Bisa bernilai null jika tujuan langsung ke penerima.
     */
    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }
}
