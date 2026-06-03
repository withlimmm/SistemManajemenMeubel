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
        Schema::table('sys_users', function (Blueprint $table) {
            $table->string('nama_lengkap', 100)->nullable()->after('email');
            $table->string('no_whatsapp', 20)->nullable()->after('nama_lengkap');
            $table->text('bio')->nullable()->after('no_whatsapp');
            $table->string('foto_profil')->nullable()->after('bio');
            // Adding preferences (email alerts, push notifications)
            $table->boolean('pref_email_alerts')->default(true)->after('foto_profil');
            $table->boolean('pref_push_notif')->default(false)->after('pref_email_alerts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sys_users', function (Blueprint $table) {
            $table->dropColumn(['nama_lengkap', 'no_whatsapp', 'bio', 'foto_profil', 'pref_email_alerts', 'pref_push_notif']);
        });
    }
};
