<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TrxPesanan;
use App\Models\TrxDetailPesanan;
use App\Models\MstPelanggan;
use App\Models\MstProduk;

class TrxPesananSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        TrxDetailPesanan::truncate();
        TrxPesanan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $pelanggan = MstPelanggan::all();
        $produk    = MstProduk::all();

        $pesananData = [
            [
                'id_pesanan'       => 'ORD-202604-001',
                'id_pelanggan'     => $pelanggan[0]->id_pelanggan,
                'tgl_pesanan'      => '2026-04-24 10:30:00',
                'status_pesanan'   => 'Menunggu Pembayaran',
                'status_pembayaran'=> 'Belum Lunas',
                'items'            => [['produk' => 0, 'qty' => 1]],
            ],
            [
                'id_pesanan'       => 'ORD-202604-002',
                'id_pelanggan'     => $pelanggan[1]->id_pelanggan,
                'tgl_pesanan'      => '2026-04-23 14:15:00',
                'status_pesanan'   => 'Diproses',
                'status_pembayaran'=> 'Lunas',
                'items'            => [['produk' => 4, 'qty' => 1], ['produk' => 3, 'qty' => 4]],
            ],
            [
                'id_pesanan'       => 'ORD-202604-003',
                'id_pelanggan'     => $pelanggan[2]->id_pelanggan,
                'tgl_pesanan'      => '2026-04-21 09:00:00',
                'status_pesanan'   => 'Diproses',
                'status_pembayaran'=> 'Lunas',
                'items'            => [['produk' => 6, 'qty' => 1], ['produk' => 2, 'qty' => 2]],
            ],
            [
                'id_pesanan'       => 'ORD-202604-004',
                'id_pelanggan'     => $pelanggan[2]->id_pelanggan,
                'tgl_pesanan'      => '2026-04-20 16:45:00',
                'status_pesanan'   => 'Dikirim',
                'status_pembayaran'=> 'Lunas',
                'items'            => [['produk' => 1, 'qty' => 1]],
            ],
            [
                'id_pesanan'       => 'ORD-202604-005',
                'id_pelanggan'     => $pelanggan[3]->id_pelanggan,
                'tgl_pesanan'      => '2026-04-18 11:20:00',
                'status_pesanan'   => 'Selesai',
                'status_pembayaran'=> 'Lunas',
                'items'            => [['produk' => 5, 'qty' => 1], ['produk' => 3, 'qty' => 2]],
            ],
        ];

        foreach ($pesananData as $data) {
            $items = $data['items'];
            unset($data['items']);

            $totalHarga = 0;
            foreach ($items as $item) {
                $totalHarga += $produk[$item['produk']]->harga * $item['qty'];
            }

            $ongkir    = 150000;
            $pesanan   = TrxPesanan::create(array_merge($data, [
                'total_harga'       => $totalHarga,
                'ongkos_kirim'      => $ongkir,
                'grand_total'       => $totalHarga + $ongkir,
                'alamat_pengiriman' => 'Jl. Contoh No. 1, Jatiroto, Wonogiri, Jawa Tengah 57694',
                'tgl_pembayaran'    => $data['status_pembayaran'] === 'Lunas' ? now() : null,
            ]));

            foreach ($items as $item) {
                $p = $produk[$item['produk']];
                TrxDetailPesanan::create([
                    'id_pesanan'           => $pesanan->id_pesanan,
                    'id_produk'            => $p->id_produk,
                    'nama_produk_snapshot' => $p->nama_produk,
                    'harga_satuan'         => $p->harga,
                    'kuantitas'            => $item['qty'],
                    'subtotal'             => $p->harga * $item['qty'],
                ]);
            }
        }
    }
}
