<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\SysUser;
use App\Models\MstPelanggan;

class CustomerSeeder extends Seeder
{
    /**
     * Seed data pelanggan dari transaksi aktual
     */
    public function run(): void
    {
        // Data pelanggan yang aktif dari transaksi
        $customers = [
            [
                'username' => 'bpk_ahmad_subarjo',
                'email' => 'ahmad.subarjo@email.com',
                'nama_lengkap' => 'Bpk. Ahmad Subarjo',
                'no_whatsapp' => '081234567890',
                'alamat_lengkap' => 'Jalan Merdeka No. 10, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'ibu_rahmawati',
                'email' => 'rahmawati@email.com',
                'nama_lengkap' => 'Ibu Rahmawati',
                'no_whatsapp' => '082345678901',
                'alamat_lengkap' => 'Jalan Gatot Subroto, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'bpk_hendra_wijaya',
                'email' => 'hendra.wijaya@email.com',
                'nama_lengkap' => 'Bpk. Hendra Wijaya',
                'no_whatsapp' => '083456789012',
                'alamat_lengkap' => 'Jalan Sudirman No. 25, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'sdr_dimas_adi',
                'email' => 'dimas.adi@email.com',
                'nama_lengkap' => 'Sdr. Dimas Adi',
                'no_whatsapp' => '084567890123',
                'alamat_lengkap' => 'Jalan Ahmad Yani, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'ibu_diana_lestari',
                'email' => 'diana.lestari@email.com',
                'nama_lengkap' => 'Ibu Diana Lestari',
                'no_whatsapp' => '085678901234',
                'alamat_lengkap' => 'Jalan Pemuda, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'bpk_suryo_putro',
                'email' => 'suryo.putro@email.com',
                'nama_lengkap' => 'Bpk. Suryo Putro',
                'no_whatsapp' => '086789012345',
                'alamat_lengkap' => 'Jalan Diponegoro, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'sari_furniture_toko',
                'email' => 'sari.furniture@email.com',
                'nama_lengkap' => 'Sari Furniture Toko',
                'no_whatsapp' => '087890123456',
                'alamat_lengkap' => 'Jalan Kartini No. 50, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'ibu_mega_utama',
                'email' => 'megautama@email.com',
                'nama_lengkap' => 'Ibu Mega Utama',
                'no_whatsapp' => '088901234567',
                'alamat_lengkap' => 'Jalan Imam Bonjol, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'bpk_agus_setiawan',
                'email' => 'agus.setiawan@email.com',
                'nama_lengkap' => 'Bpk. Agus Setiawan',
                'no_whatsapp' => '089012345678',
                'alamat_lengkap' => 'Jalan Rajawali, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
            [
                'username' => 'sdr_rian_hidayat',
                'email' => 'rian.hidayat@email.com',
                'nama_lengkap' => 'Sdr. Rian Hidayat',
                'no_whatsapp' => '089123456789',
                'alamat_lengkap' => 'Jalan Budi Utomo, Jatiroto',
                'kota' => 'Jatiroto',
                'provinsi' => 'Jawa Timur',
                'kode_pos' => '62261',
            ],
        ];

        foreach ($customers as $data) {
            $user = SysUser::firstOrCreate(
                ['username' => $data['username']],
                [
                    'email' => $data['email'],
                    'password' => Hash::make('pelanggan123'),
                    'role' => 'pelanggan',
                    'is_active' => true,
                ]
            );

            MstPelanggan::firstOrCreate(
                ['id_user' => $user->id_user],
                [
                    'nama_lengkap' => $data['nama_lengkap'],
                    'no_whatsapp' => $data['no_whatsapp'],
                    'alamat_lengkap' => $data['alamat_lengkap'],
                    'kota' => $data['kota'],
                    'provinsi' => $data['provinsi'],
                    'kode_pos' => $data['kode_pos'],
                ]
            );
        }
    }
}
