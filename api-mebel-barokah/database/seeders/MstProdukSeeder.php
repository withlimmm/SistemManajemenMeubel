<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\MstKategori;
use App\Models\MstProduk;

class MstProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MstProduk::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $meja    = MstKategori::where('slug', 'meja')->value('id_kategori');
        $kursi   = MstKategori::where('slug', 'kursi')->value('id_kategori');
        $lemari  = MstKategori::where('slug', 'lemari')->value('id_kategori');
        $tempat  = MstKategori::where('slug', 'tempat-tidur')->value('id_kategori');
        $sofa    = MstKategori::where('slug', 'sofa')->value('id_kategori');

        $produk = [
            // ── Meja ───────────────────────────────────────
            [
                'id_kategori'     => $meja,
                'kode_produk'     => 'PRD-001',
                'nama_produk'     => 'Meja Makan Minimalis 4 Kursi',
                'deskripsi_produk'=> 'Meja makan dari kayu jati solid, cocok untuk keluarga 4 orang. Desain minimalis modern.',
                'kualitas_kayu'   => 'Kayu Jati',
                'dimensi'         => '120x70x75 cm',
                'berat_kg'        => 35.00,
                'harga'           => 2500000,
                'stok'            => 8,
            ],
            [
                'id_kategori'     => $meja,
                'kode_produk'     => 'PRD-002',
                'nama_produk'     => 'Meja Kerja Kayu Mahoni',
                'deskripsi_produk'=> 'Meja kerja ergonomis dari kayu mahoni pilihan dengan laci penyimpanan.',
                'kualitas_kayu'   => 'Kayu Mahoni',
                'dimensi'         => '100x60x75 cm',
                'berat_kg'        => 22.00,
                'harga'           => 1800000,
                'stok'            => 12,
            ],
            // ── Kursi ──────────────────────────────────────
            [
                'id_kategori'     => $kursi,
                'kode_produk'     => 'PRD-003',
                'nama_produk'     => 'Kursi Tamu Ukir Jepara',
                'deskripsi_produk'=> 'Set kursi tamu dengan ukiran khas Jepara, kayu jati grade A.',
                'kualitas_kayu'   => 'Kayu Jati Grade A',
                'dimensi'         => '55x55x90 cm',
                'berat_kg'        => 12.00,
                'harga'           => 850000,
                'stok'            => 20,
            ],
            [
                'id_kategori'     => $kursi,
                'kode_produk'     => 'PRD-004',
                'nama_produk'     => 'Kursi Makan Kayu Sungkai',
                'deskripsi_produk'=> 'Kursi makan simpel dan kuat dari kayu sungkai, mudah dibersihkan.',
                'kualitas_kayu'   => 'Kayu Sungkai',
                'dimensi'         => '45x45x85 cm',
                'berat_kg'        => 7.50,
                'harga'           => 450000,
                'stok'            => 35,
            ],
            // ── Lemari ─────────────────────────────────────
            [
                'id_kategori'     => $lemari,
                'kode_produk'     => 'PRD-005',
                'nama_produk'     => 'Lemari Pakaian 3 Pintu Sliding',
                'deskripsi_produk'=> 'Lemari pakaian 3 pintu sistem geser, kayu mahoni dengan finishing duco.',
                'kualitas_kayu'   => 'Kayu Mahoni',
                'dimensi'         => '180x60x200 cm',
                'berat_kg'        => 85.00,
                'harga'           => 4500000,
                'stok'            => 5,
            ],
            [
                'id_kategori'     => $lemari,
                'kode_produk'     => 'PRD-006',
                'nama_produk'     => 'Lemari Buku Rak Terbuka',
                'deskripsi_produk'=> 'Lemari buku 5 rak terbuka dari kayu pinus, cocok untuk ruang kerja.',
                'kualitas_kayu'   => 'Kayu Pinus',
                'dimensi'         => '80x30x180 cm',
                'berat_kg'        => 28.00,
                'harga'           => 1200000,
                'stok'            => 10,
            ],
            // ── Tempat Tidur ───────────────────────────────
            [
                'id_kategori'     => $tempat,
                'kode_produk'     => 'PRD-007',
                'nama_produk'     => 'Tempat Tidur Minimalis Queen Size',
                'deskripsi_produk'=> 'Ranjang queen size dari kayu jati, desain minimalis dengan headboard rendah.',
                'kualitas_kayu'   => 'Kayu Jati',
                'dimensi'         => '160x200x40 cm',
                'berat_kg'        => 65.00,
                'harga'           => 3800000,
                'stok'            => 6,
            ],
            // ── Sofa ───────────────────────────────────────
            [
                'id_kategori'     => $sofa,
                'kode_produk'     => 'PRD-008',
                'nama_produk'     => 'Sofa Kayu 3 Seater',
                'deskripsi_produk'=> 'Sofa kayu jati 3 dudukan dengan bantal cushion tebal, cocok untuk ruang tamu.',
                'kualitas_kayu'   => 'Kayu Jati',
                'dimensi'         => '190x80x85 cm',
                'berat_kg'        => 55.00,
                'harga'           => 5200000,
                'stok'            => 4,
            ],
        ];

        foreach ($produk as $item) {
            MstProduk::create($item + ['is_active' => true]);
        }
    }
}
