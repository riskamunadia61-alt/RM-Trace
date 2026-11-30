<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'customer_id',
        'scenario_id',
        'tracking_number',
        'shipment_name',
        'status',
        'transport_preference',

        // Informasi asal dan tujuan shipment
        'origin',
        'destination',

        // Informasi pengirim
        'sender_name',
        'sender_phone',
        'sender_address',
        'sender_city',
        'sender_country',
        'sender_latitude',
        'sender_longitude',

        // Informasi penerima
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'recipient_city',
        'recipient_country',
        'recipient_latitude',
        'recipient_longitude',

        // Informasi barang
        'cargo_type',
        'weight',
        'volume',

        // Informasi waktu pengiriman
        'expected_departure',
        'estimated_delivery',
        'actual_delivery',

        // Informasi tambahan
        'description',

        // Relasi carrier dan lokasi
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'volume' => 'decimal:2',

            'sender_latitude' => 'decimal:7',
            'sender_longitude' => 'decimal:7',
            'recipient_latitude' => 'decimal:7',
            'recipient_longitude' => 'decimal:7',

            'expected_departure' => 'datetime',
            'estimated_delivery' => 'datetime',
            'actual_delivery' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Customer
    |--------------------------------------------------------------------------
    */

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Scenario
    |--------------------------------------------------------------------------
    */

    public function scenario(): BelongsTo
    {
        return $this->belongsTo(ShipmentScenario::class, 'scenario_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Carrier
    |--------------------------------------------------------------------------
    */

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Lokasi Asal
    |--------------------------------------------------------------------------
    */

    public function originLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Lokasi Tujuan
    |--------------------------------------------------------------------------
    */

    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Shipment Items
    |--------------------------------------------------------------------------
    */

    public function shipmentItems(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Tracking Events
    |--------------------------------------------------------------------------
    */

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Shipment Exceptions
    |--------------------------------------------------------------------------
    */

    public function shipmentExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Notifications
    |--------------------------------------------------------------------------
    */

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Shipment Routes
    |--------------------------------------------------------------------------
    */

    public function shipmentRoutes(): HasMany
    {
        return $this->hasMany(ShipmentRoute::class)
            ->orderBy('sequence');
    }
}
