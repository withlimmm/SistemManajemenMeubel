<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_request_model', function (Blueprint $table) {
            $table->unsignedInteger('id_request')->autoIncrement();
            $table->string('id_pesanan', 20)->nullable();
            $table->unsignedInteger('id_pelanggan');
            $table->string('judul_request', 200);
            $table->text('catatan_desain');
            $table->string('file_referensi', 255)->nullable();
            $table->decimal('estimasi_harga', 15, 2)->nullable();
            $table->enum('status_revisi', [
                'Menunggu Persetujuan',
                'Revisi',
                'Disetujui',
                'Ditolak'
            ])->default('Menunggu Persetujuan');
            $table->enum('status_produksi', [
                'Menunggu Produksi',
                'Pembahanan/Pemotongan',
                'Perakitan',
                'Finishing',
                'Siap Kirim',
                'Selesai'
            ])->nullable();
            $table->text('catatan_admin')->nullable();
            $table->dateTime('tgl_request');
            $table->timestamps();

            $table->foreign('id_pesanan')
                  ->references('id_pesanan')
                  ->on('trx_pesanan')
                  ->onDelete('set null');

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('mst_pelanggan')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_request_model');
    }
};
