
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            // Informasi pengirim
            $table->string('sender_name')->nullable();
            $table->string('sender_phone', 30)->nullable();
            $table->text('sender_address')->nullable();
            $table->string('sender_city')->nullable();
            $table->string('sender_country')->nullable();

            // Informasi penerima
            $table->string('recipient_name')->nullable();
            $table->string('recipient_phone', 30)->nullable();
            $table->text('recipient_address')->nullable();
            $table->string('recipient_city')->nullable();
            $table->string('recipient_country')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'sender_name',
                'sender_phone',
                'sender_address',
                'sender_city',
                'sender_country',
                'recipient_name',
                'recipient_phone',
                'recipient_address',
                'recipient_city',
                'recipient_country',
            ]);
        });
    }
};
