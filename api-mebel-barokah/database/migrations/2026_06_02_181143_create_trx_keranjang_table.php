<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_keranjang', function (Blueprint $table) {
            $table->id('id_keranjang');
            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_produk');
            $table->integer('kuantitas');
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')
                  ->on('mst_pelanggan')
                  ->onDelete('cascade');

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('mst_produk')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_keranjang');
    }
};
