<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TrxRequestModel;
use App\Models\MstPelanggan;

/**
 * TrxRequestModelSeeder
 *
 * Mengisi data awal permintaan custom model furnitur untuk tampilan Kanban.
 * Setiap status revisi diwakili oleh minimal 1–2 request.
 */
class TrxRequestModelSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        TrxRequestModel::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $pelanggan = MstPelanggan::all();

        if ($pelanggan->isEmpty()) {
            $this->command->warn('TrxRequestModelSeeder: Tidak ada pelanggan, skip.');
            return;
        }

        $data = [
            [
                'judul_request'  => 'Meja Makan Kayu Jati 6 Kursi',
                'status_revisi'  => 'Menunggu Persetujuan',
                'catatan_desain' => 'Meja makan kayu jati ukuran 2×1 meter dengan finishing natural dan 6 kursi serasi.',
                'tgl_request'    => now()->subDays(5),
            ],
            [
                'judul_request'  => 'Lemari Pakaian 3 Pintu Minimalis',
                'status_revisi'  => 'Menunggu Persetujuan',
                'catatan_desain' => 'Lemari pakaian 3 pintu model minimalis modern, warna walnut, tinggi 220 cm.',
                'tgl_request'    => now()->subDays(3),
            ],
            [
                'judul_request'  => 'Kursi Tamu Sudut L-Shape',
                'status_revisi'  => 'Revisi',
                'catatan_desain' => 'Kursi tamu sudut (L-shape). Minta warna bantalan diganti ke abu-abu muda, rangka tetap kayu mahoni.',
                'catatan_admin'  => 'Silakan konfirmasi ukuran lebar sofa dan pilihan kain pelapis.',
                'tgl_request'    => now()->subDays(10),
            ],
            [
                'judul_request'  => 'Set Meja Kerja Kantor',
                'status_revisi'  => 'Disetujui',
                'catatan_desain' => 'Set meja kerja kantor. Desain sudah oke, siap masuk antrean produksi.',
                'catatan_admin'  => 'Desain telah disetujui. Estimasi selesai 3 minggu.',
                'estimasi_harga' => 4500000,
                'tgl_request'    => now()->subDays(14),
            ],
            [
                'judul_request'  => 'Tempat Tidur Custom 2.5×2.2 Meter',
                'status_revisi'  => 'Ditolak',
                'catatan_desain' => 'Tempat tidur berukuran custom 2.5×2.2 meter, material kayu pinus.',
                'catatan_admin'  => 'Maaf, ukuran ini melebihi kapasitas mesin produksi kami saat ini.',
                'tgl_request'    => now()->subDays(20),
            ],
        ];

        foreach ($data as $index => $item) {
            $p = $pelanggan->get($index % $pelanggan->count());

            TrxRequestModel::create([
                'id_pelanggan'   => $p->id_pelanggan,
                'judul_request'  => $item['judul_request'],
                'catatan_desain' => $item['catatan_desain'],
                'status_revisi'  => $item['status_revisi'],
                'catatan_admin'  => $item['catatan_admin'] ?? null,
                'estimasi_harga' => $item['estimasi_harga'] ?? null,
                'tgl_request'    => $item['tgl_request'],
            ]);
        }
    }
}
