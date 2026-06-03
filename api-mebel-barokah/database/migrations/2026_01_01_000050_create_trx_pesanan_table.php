<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_pesanan', function (Blueprint $table) {
            $table->string('id_pesanan', 20)->primary();
            $table->unsignedInteger('id_pelanggan');
            $table->dateTime('tgl_pesanan');
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->decimal('ongkos_kirim', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->text('alamat_pengiriman');
            $table->text('catatan_pesanan')->nullable();
            $table->enum('status_pesanan', [
                'Menunggu Ongkir',
                'Menunggu Pembayaran',
                'Diproses',
                'Dikirim',
                'Selesai',
                'Dibatalkan'
            ])->default('Menunggu Ongkir');
            $table->enum('status_pembayaran', ['Belum Bayar', 'DP', 'Lunas'])->default('Belum Bayar');
            $table->decimal('jumlah_dp', 15, 2)->default(0);
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->dateTime('tgl_pembayaran')->nullable();
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('mst_pelanggan')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_pesanan');
    }
};
