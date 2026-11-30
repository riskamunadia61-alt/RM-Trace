
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_routes', function (Blueprint $table) {

            // Lokasi tujuan boleh kosong jika tujuan segmen
            // adalah alamat langsung penerima.
            $table->foreignId('destination_location_id')
                ->nullable()
                ->change();

            // Penanda bahwa segmen berakhir di alamat penerima.
            $table->boolean('is_recipient_destination')
                ->default(false)
                ->after('destination_location_id');
        });
    }

    public function down(): void
    {
        Schema::table('shipment_routes', function (Blueprint $table) {

            $table->dropColumn('is_recipient_destination');

            // Mengembalikan destination_location_id
            // menjadi wajib diisi.
            $table->foreignId('destination_location_id')
                ->nullable(false)
                ->change();
        });
    }
};
