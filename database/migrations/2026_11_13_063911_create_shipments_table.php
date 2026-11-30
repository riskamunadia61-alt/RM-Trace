
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            // Identitas pengiriman
            $table->string('tracking_number')->unique();
            $table->string('shipment_name');
            $table->string('status')->default('CREATED');

            // Informasi asal dan tujuan
            $table->string('origin');
            $table->string('destination');

            // Informasi waktu pengiriman
            $table->dateTime('estimated_delivery')->nullable();
            $table->dateTime('actual_delivery')->nullable();

            // Informasi tambahan
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
