
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengiriman
            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            // Relasi ke lokasi (boleh kosong)
            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            // Informasi peristiwa tracking
            $table->string('status');
            $table->string('event_name');
            $table->text('description')->nullable();

            // Waktu terjadinya peristiwa
            $table->dateTime('event_time');

            // Sumber informasi tracking
            $table->string('source')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
