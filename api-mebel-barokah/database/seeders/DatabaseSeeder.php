<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database dengan data master dan transaksi UD Barokah Jatiroto
     *
     * Urutan seeding:
     * 1. SysUserSeeder - Setup admin user
     * 2. CategorySeeder - Kategori produk (Ruang Tamu, Ruang Tidur, dll)
     * 3. ProductSeeder - Data produk furniture (25 items)
     * 4. CustomerSeeder - Data pelanggan yang aktif
     * 5. TransactionSeeder - Transaksi dan pembayaran
     */
    public function run(): void
    {
        $this->call([
            SysUserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CustomerSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
