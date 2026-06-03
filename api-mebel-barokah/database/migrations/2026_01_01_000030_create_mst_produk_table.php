<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_produk', function (Blueprint $table) {
            $table->unsignedInteger('id_produk')->autoIncrement();
            $table->unsignedInteger('id_kategori');
            $table->string('kode_produk', 20)->unique();
            $table->string('nama_produk', 200);
            $table->text('deskripsi_produk')->nullable();
            $table->string('kualitas_kayu', 100);
            $table->string('dimensi', 100)->nullable()->comment('Format: PxLxT cm');
            $table->decimal('berat_kg', 8, 2)->nullable();
            $table->decimal('harga', 15, 2);
            $table->integer('stok')->default(0);
            $table->string('gambar_produk', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('mst_kategori')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_produk');
    }
};
