<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\SysUser;
use App\Models\MstPelanggan;

class SysUserSeeder extends Seeder
{
    public function run(): void
    {
        // Disable FK checks agar truncate bisa berjalan
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MstPelanggan::truncate();
        SysUser::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── Admin UD. Barokah ─────────────────────────────
        SysUser::create([
            'username'  => 'admin',
            'email'     => 'admin@udbarokah.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // ── Pelanggan Demo ───────────────────────────────
        $pelangganUsers = [
            ['username' => 'budi_santoso',  'email' => 'budi@example.com',  'name' => 'Budi Santoso',  'wa' => '081234567890'],
            ['username' => 'siti_aminah',   'email' => 'siti@example.com',  'name' => 'Siti Aminah',   'wa' => '082345678901'],
            ['username' => 'andi_wijaya',   'email' => 'andi@example.com',  'name' => 'Andi Wijaya',   'wa' => '083456789012'],
            ['username' => 'ratna_sari',    'email' => 'ratna@example.com', 'name' => 'Ratna Sari',    'wa' => '084567890123'],
        ];

        foreach ($pelangganUsers as $data) {
            $user = SysUser::create([
                'username'  => $data['username'],
                'email'     => $data['email'],
                'password'  => Hash::make('pelanggan123'),
                'role'      => 'pelanggan',
                'is_active' => true,
            ]);

            \App\Models\MstPelanggan::create([
                'id_user'       => $user->id_user,
                'nama_lengkap'  => $data['name'],
                'no_whatsapp'   => $data['wa'],
                'alamat_lengkap' => 'Jl. Contoh No. 1, Jatiroto, Wonogiri, Jawa Tengah',
                'kota'          => 'Wonogiri',
                'provinsi'      => 'Jawa Tengah',
                'kode_pos'      => '57694',
            ]);
        }
    }
}
