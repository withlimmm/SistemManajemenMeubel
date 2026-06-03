<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MstKategori;
use App\Models\MstProduk;

class ProductSeeder extends Seeder
{
    /**
     * Seed data produk ke database berdasarkan data asli UD Barokah Jatiroto
     */
    public function run(): void
    {
        // Ambil kategori yang sudah di-seed
        $categories = MstKategori::all()->keyBy('slug');

        $products = [
            // Ruang Tamu
            [
                'id_kategori' => $categories['ruang-tamu']->id_kategori,
                'kode_produk' => 'RTM-001',
                'nama_produk' => 'Set Kursi Tamu Minimalis Gajah',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 5_390_000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $categories['ruang-makan']->id_kategori,
                'kode_produk' => 'RMK-001',
                'nama_produk' => 'Kursi Bale-Bale / Resban Ukir Jepara',
                'kualitas_kayu' => 'Kayu Jati (Mentah)',
                'harga' => 1_000_000,
                'stok' => 5,
            ],
            [
                'id_kategori' => $categories['ruang-tidur']->id_kategori,
                'kode_produk' => 'RTD-001',
                'nama_produk' => 'Lemari Pakaian 3 Pintu Sleding Modern',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 5_900_000,
                'stok' => 2,
            ],
            [
                'id_kategori' => $categories['ruang-tamu']->id_kategori,
                'kode_produk' => 'RTM-002',
                'nama_produk' => 'Bufet Meja TV Retro Minimalis (6 Laci)',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 2_500_000,
                'stok' => 4,
            ],
            [
                'id_kategori' => $categories['ruang-makan']->id_kategori,
                'kode_produk' => 'RMK-002',
                'nama_produk' => 'Set Meja Makan Keluarga (4 Kursi)',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 6_000_000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $categories['ruang-tidur']->id_kategori,
                'kode_produk' => 'RTD-002',
                'nama_produk' => 'Dipan / Ranjang Tidur Minimalis (160x200)',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 3_500_000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $categories['ruang-kerja']->id_kategori,
                'kode_produk' => 'RK-001',
                'nama_produk' => 'Meja Kantor / Kerja Direktur (5 Laci)',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 1_850_000,
                'stok' => 2,
            ],
            [
                'id_kategori' => $categories['lainnya']->id_kategori,
                'kode_produk' => 'LAN-001',
                'nama_produk' => 'Rak Sepatu / Lemari Sandal Minimalis',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 1_750_000,
                'stok' => 1,
            ],
            [
                'id_kategori' => $categories['dekorasi']->id_kategori,
                'kode_produk' => 'DEK-001',
                'nama_produk' => 'Cermin Hias Dinding / Figura Kaca Bulat',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 500_000,
                'stok' => 10,
            ],
            [
                'id_kategori' => $categories['lainnya']->id_kategori,
                'kode_produk' => 'LAN-002',
                'nama_produk' => 'Meja Dispenser / Nakas Serbaguna 2 Laci',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 450_000,
                'stok' => 8,
            ],
            [
                'id_kategori' => $categories['ruang-tidur']->id_kategori,
                'kode_produk' => 'RTD-003',
                'nama_produk' => 'Lemari Pakaian 2 Pintu Ukir Klasik',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 4_200_000,
                'stok' => 2,
            ],
            [
                'id_kategori' => $categories['ruang-makan']->id_kategori,
                'kode_produk' => 'RMK-003',
                'nama_produk' => 'Set Meja Makan Mewah Ganesha (6 Kursi)',
                'kualitas_kayu' => 'Kayu Jati Premium',
                'harga' => 9_500_000,
                'stok' => 1,
            ],
            [
                'id_kategori' => $categories['luar-ruangan']->id_kategori,
                'kode_produk' => 'LR-001',
                'nama_produk' => 'Kursi Teras Minimalis Model Mangkok',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 1_350_000,
                'stok' => 4,
            ],
            [
                'id_kategori' => $categories['ruang-tamu']->id_kategori,
                'kode_produk' => 'RTM-003',
                'nama_produk' => 'Kursi Goyang Relaksasi Ukir',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 1_600_000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $categories['ruang-tidur']->id_kategori,
                'kode_produk' => 'RTD-004',
                'nama_produk' => 'Meja Rias / Tolet Kartini Kayu Jati',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 2_800_000,
                'stok' => 2,
            ],
            [
                'id_kategori' => $categories['ruang-tamu']->id_kategori,
                'kode_produk' => 'RTM-004',
                'nama_produk' => 'Lemari Pajangan / Hias Selendang',
                'kualitas_kayu' => 'Kayu Jati Kaca',
                'harga' => 3_900_000,
                'stok' => 2,
            ],
            [
                'id_kategori' => $categories['ruang-tamu']->id_kategori,
                'kode_produk' => 'RTM-005',
                'nama_produk' => 'Bufet Pendek Ukir Klasik (P200 cm)',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 3_200_000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $categories['dekorasi']->id_kategori,
                'kode_produk' => 'DEK-002',
                'nama_produk' => 'Meja Konsul Laci Kaki Lengkung',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 1_450_000,
                'stok' => 4,
            ],
            [
                'id_kategori' => $categories['ruang-tidur']->id_kategori,
                'kode_produk' => 'RTD-005',
                'nama_produk' => 'Dipan Anak Tingkat / Sorong',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 4_800_000,
                'stok' => 1,
            ],
            [
                'id_kategori' => $categories['ruang-kerja']->id_kategori,
                'kode_produk' => 'RK-002',
                'nama_produk' => 'Rak Buku / Sekat Ruangan Minimalis Modern',
                'kualitas_kayu' => 'Kayu Jati Kaca',
                'harga' => 2_900_000,
                'stok' => 3,
            ],
            [
                'id_kategori' => $categories['ruang-tamu']->id_kategori,
                'kode_produk' => 'RTM-006',
                'nama_produk' => 'Set Kursi Tamu Sudut Minimalis L',
                'kualitas_kayu' => 'Kayu Jati Solid',
                'harga' => 4_500_000,
                'stok' => 2,
            ],
            [
                'id_kategori' => $categories['lainnya']->id_kategori,
                'kode_produk' => 'LAN-003',
                'nama_produk' => 'Pintu Rumah Kusen Ukir Segitiga',
                'kualitas_kayu' => 'Kayu Jati Perhutani',
                'harga' => 3_750_000,
                'stok' => 5,
            ],
            [
                'id_kategori' => $categories['ruang-makan']->id_kategori,
                'kode_produk' => 'RMK-004',
                'nama_produk' => 'Kursi Bar Tinggi Minimalis Kayu',
                'kualitas_kayu' => 'Kayu Jati Akasia',
                'harga' => 350_000,
                'stok' => 12,
            ],
            [
                'id_kategori' => $categories['dekorasi']->id_kategori,
                'kode_produk' => 'DEK-003',
                'nama_produk' => 'Gebyok Ukir Jawa Klasik (Lebar 3m)',
                'kualitas_kayu' => 'Kayu Jati Tua',
                'harga' => 14_500_000,
                'stok' => 1,
            ],
            [
                'id_kategori' => $categories['ruang-tidur']->id_kategori,
                'kode_produk' => 'RTD-006',
                'nama_produk' => 'Nakas Kecil / Bedside Table 3 Laci',
                'kualitas_kayu' => 'Kayu Jati',
                'harga' => 650_000,
                'stok' => 7,
            ],
        ];

        foreach ($products as $product) {
            MstProduk::firstOrCreate(
                ['kode_produk' => $product['kode_produk']],
                $product
            );
        }
    }
}
