<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_detail_pesanan', function (Blueprint $table) {
            $table->unsignedInteger('id_detail')->autoIncrement();
            $table->string('id_pesanan', 20);
            $table->unsignedInteger('id_produk');
            $table->string('nama_produk_snapshot', 200);
            $table->decimal('harga_satuan', 15, 2);
            $table->integer('kuantitas');
            $table->decimal('subtotal', 15, 2);

            $table->foreign('id_pesanan')
                  ->references('id_pesanan')
                  ->on('trx_pesanan')
                  ->onDelete('cascade');

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('mst_produk')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_detail_pesanan');
    }
};
