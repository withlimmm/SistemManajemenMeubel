<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->string('id_pesanan', 20);
            $table->enum('tipe_pembayaran', ['DP', 'Pelunasan']);
            $table->decimal('nominal', 15, 2);
            $table->string('bukti_transfer', 255)->nullable();
            $table->dateTime('tgl_pembayaran');
            $table->enum('status_verifikasi', ['Menunggu', 'Diterima', 'Ditolak'])->default('Menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->foreign('id_pesanan')
                  ->references('id_pesanan')
                  ->on('trx_pesanan')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_pembayaran');
    }
};
