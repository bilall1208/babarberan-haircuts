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
        Schema::create('antrian', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->unsignedSmallInteger('nomor');
        $table->string('nama', 60)->nullable();
        $table->string('status', 12)->default('menunggu');   // menunggu | dilayani | selesai | dilewati
        $table->timestamp('dipanggil_at')->nullable();
        $table->timestamp('selesai_at')->nullable();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();

        $table->unique(['tanggal', 'nomor']);
        $table->index(['tanggal', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrian');
    }
};
