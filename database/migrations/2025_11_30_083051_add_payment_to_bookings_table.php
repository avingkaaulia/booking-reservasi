<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {

            // Tambahan kolom pembayaran
            $table->string('payment_status')->default('unpaid');
            $table->integer('payment_amount')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {

            // Menghapus kolom jika rollback
            $table->dropColumn('payment_status');
            $table->dropColumn('payment_amount');

        });
    }
};
