
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->decimal('sender_latitude', 10, 7)->nullable();
            $table->decimal('sender_longitude', 10, 7)->nullable();

            $table->decimal('recipient_latitude', 10, 7)->nullable();
            $table->decimal('recipient_longitude', 10, 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'sender_latitude',
                'sender_longitude',
                'recipient_latitude',
                'recipient_longitude',
            ]);
        });
    }
};
