<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_pelanggan', function (Blueprint $table) {
            $table->unsignedInteger('id_pelanggan')->autoIncrement();
            $table->unsignedInteger('id_user');
            $table->string('nama_lengkap', 150);
            $table->string('no_whatsapp', 20);
            $table->text('alamat_lengkap');
            $table->string('kota', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('sys_users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_pelanggan');
    }
};
