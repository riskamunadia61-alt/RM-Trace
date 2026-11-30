
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_routes', function (Blueprint $table) {
            $table->id();

            // Relasi ke shipment utama
            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            // Urutan segmen perjalanan
            $table->unsignedInteger('sequence');

            // Moda transportasi: ROAD, SEA, AIR
            $table->string('transport_mode', 20);

            // Lokasi awal dan akhir segmen
            $table->foreignId('origin_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->foreignId('destination_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            // Geometri jalur dalam format GeoJSON
            $table->longText('route_geometry')->nullable();

            // Informasi perjalanan
            $table->decimal('distance_km', 12, 2)->nullable();
            $table->unsignedInteger('estimated_duration_minutes')->nullable();

            // Status segmen perjalanan
            $table->string('status', 30)->default('PENDING');

            // Waktu perjalanan
            $table->dateTime('estimated_departure')->nullable();
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('estimated_arrival')->nullable();
            $table->dateTime('actual_arrival')->nullable();

            $table->timestamps();

            // Mencegah urutan segmen ganda dalam satu shipment
            $table->unique(
                ['shipment_id', 'sequence'],
                'shipment_routes_shipment_sequence_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_routes');
    }
};
