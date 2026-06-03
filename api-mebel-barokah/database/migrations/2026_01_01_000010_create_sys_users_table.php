<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sys_users', function (Blueprint $table) {
            $table->unsignedInteger('id_user')->autoIncrement();
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique()->nullable();
            $table->string('password', 255);
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sys_users');
    }
};
