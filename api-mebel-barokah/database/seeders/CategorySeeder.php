<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MstKategori;

class CategorySeeder extends Seeder
{
    /**
     * Seed kategori produk ke database
     */
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Ruang Tamu',
                'slug' => 'ruang-tamu',
                'deskripsi' => 'Furnitur untuk ruang tamu dan area keluarga',
            ],
            [
                'nama_kategori' => 'Ruang Tidur',
                'slug' => 'ruang-tidur',
                'deskripsi' => 'Furnitur kamar tidur dan tempat istirahat',
            ],
            [
                'nama_kategori' => 'Ruang Makan',
                'slug' => 'ruang-makan',
                'deskripsi' => 'Meja makan dan kursi makan',
            ],
            [
                'nama_kategori' => 'Ruang Kerja',
                'slug' => 'ruang-kerja',
                'deskripsi' => 'Furnitur kantor dan ruang kerja',
            ],
            [
                'nama_kategori' => 'Luar Ruangan',
                'slug' => 'luar-ruangan',
                'deskripsi' => 'Furnitur outdoor dan teras',
            ],
            [
                'nama_kategori' => 'Dekorasi',
                'slug' => 'dekorasi',
                'deskripsi' => 'Hiasan dan dekorasi rumah',
            ],
            [
                'nama_kategori' => 'Lainnya',
                'slug' => 'lainnya',
                'deskripsi' => 'Furnitur dan aksesori lainnya',
            ],
        ];

        foreach ($categories as $category) {
            MstKategori::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
