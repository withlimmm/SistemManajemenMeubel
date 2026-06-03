<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_stok', function (Blueprint $table) {
            $table->id('id_stok');
            $table->unsignedInteger('id_produk');
            $table->enum('tipe_transaksi', ['Masuk', 'Keluar', 'Penyesuaian']);
            $table->integer('jumlah');
            $table->integer('stok_akhir');
            $table->string('keterangan', 255)->nullable();
            $table->unsignedInteger('id_user')->nullable()->comment('Admin yang melakukan penyesuaian');
            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('mst_produk')
                  ->onDelete('cascade');

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('sys_users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_stok');
    }
};
