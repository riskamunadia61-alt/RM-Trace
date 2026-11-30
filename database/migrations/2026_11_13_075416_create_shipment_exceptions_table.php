
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_exceptions', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengiriman
            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            // Informasi kendala
            $table->string('exception_type');
            $table->string('severity')->default('LOW');
            $table->text('description');

            // Waktu kejadian dan penyelesaian
            $table->dateTime('reported_at');
            $table->dateTime('resolved_at')->nullable();

            // Status penanganan kendala
            $table->string('status')->default('OPEN');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_exceptions');
    }
};
