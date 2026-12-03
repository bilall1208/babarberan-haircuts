<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->bigInteger('total')->default(0)->change();          // boleh negatif
            $table->bigInteger('jumlah_bayar')->default(0)->change();
            $table->string('catatan', 150)->nullable()->after('referensi');
            $table->unsignedBigInteger('koreksi_dari')->nullable()->index()->after('catatan');
        });

        Schema::table('transaksi_detail', function (Blueprint $table) {
            $table->smallInteger('qty')->change();                      // boleh negatif
            $table->bigInteger('subtotal')->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn(['catatan', 'koreksi_dari']);
        });
    }
};
