
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('cargo_type')->nullable()->after('shipment_name');

            $table->decimal('weight', 10, 2)->nullable()->after('cargo_type');

            $table->decimal('volume', 10, 2)->nullable()->after('weight');

            $table->dateTime('expected_departure')->nullable()->after('estimated_delivery');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);

            $table->dropColumn([
                'customer_id',
                'cargo_type',
                'weight',
                'volume',
                'expected_departure',
            ]);
        });
    }
};
