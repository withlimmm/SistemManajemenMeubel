<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\MstKategori;
use App\Models\MstProduk;

class MstKategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MstProduk::truncate();
        MstKategori::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kategori = [
            ['nama_kategori' => 'Meja',          'slug' => 'meja',          'deskripsi' => 'Berbagai jenis meja kayu berkualitas tinggi'],
            ['nama_kategori' => 'Kursi',         'slug' => 'kursi',         'deskripsi' => 'Kursi kayu nyaman untuk berbagai kebutuhan'],
            ['nama_kategori' => 'Lemari',        'slug' => 'lemari',        'deskripsi' => 'Lemari kayu dengan berbagai ukuran dan desain'],
            ['nama_kategori' => 'Tempat Tidur',  'slug' => 'tempat-tidur',  'deskripsi' => 'Ranjang dan tempat tidur dari kayu pilihan'],
            ['nama_kategori' => 'Sofa',          'slug' => 'sofa',          'deskripsi' => 'Sofa kayu dengan berbagai pilihan bahan pelapis'],
            ['nama_kategori' => 'Rak',           'slug' => 'rak',           'deskripsi' => 'Rak buku, rak dinding, dan rak serbaguna'],
            ['nama_kategori' => 'Bufet & Credenza', 'slug' => 'bufet-credenza', 'deskripsi' => 'Bufet dan credenza untuk ruang tamu dan ruang makan'],
        ];

        foreach ($kategori as $item) {
            MstKategori::create($item + ['is_active' => true]);
        }
    }
}
