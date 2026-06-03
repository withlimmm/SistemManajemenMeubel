<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MstPelanggan;
use App\Models\MstProduk;
use App\Models\TrxPesanan;
use App\Models\TrxDetailPesanan;
use App\Models\TrxPembayaran;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Seed data transaksi beserta detail dan pembayaran
     */
    public function run(): void
    {
        // Data transaksi aktual dari periode May-June 2026
        // Mapping nama_pelanggan ke username untuk lookup yang akurat
        $transactions = [
            [
                'id_pesanan' => 'TRX-001',
                'username' => 'bpk_ahmad_subarjo',
                'tgl_pesanan' => '2026-05-10',
                'produk_kode' => 'RTM-001',
                'total_harga' => 5_390_000,
                'metode_pembayaran' => 'Transfer BCA',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'id_pesanan' => 'TRX-002',
                'username' => 'ibu_rahmawati',
                'tgl_pesanan' => '2026-05-12',
                'produk_kode' => 'RTD-001',
                'total_harga' => 5_900_000,
                'metode_pembayaran' => 'Transfer BCA',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'id_pesanan' => 'TRX-003',
                'username' => 'bpk_hendra_wijaya',
                'tgl_pesanan' => '2026-05-15',
                'produk_kode' => 'RMK-002',
                'total_harga' => 6_000_000,
                'metode_pembayaran' => 'Transfer Mandiri',
                'status_pembayaran' => 'DP 50%',
            ],
            [
                'id_pesanan' => 'TRX-004',
                'username' => 'sdr_dimas_adi',
                'tgl_pesanan' => '2026-05-18',
                'produk_kode' => 'RTD-002',
                'total_harga' => 3_500_000,
                'metode_pembayaran' => 'Tunai',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'id_pesanan' => 'TRX-005',
                'username' => 'ibu_diana_lestari',
                'tgl_pesanan' => '2026-05-20',
                'produk_kode' => 'RTM-005',
                'total_harga' => 2_800_000,
                'metode_pembayaran' => 'Transfer BCA',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'id_pesanan' => 'TRX-006',
                'username' => 'bpk_suryo_putro',
                'tgl_pesanan' => '2026-05-22',
                'produk_kode' => 'DEK-003',
                'total_harga' => 14_500_000,
                'metode_pembayaran' => 'Transfer BCA',
                'status_pembayaran' => 'DP 30%',
            ],
            [
                'id_pesanan' => 'TRX-007',
                'username' => 'sari_furniture_toko',
                'tgl_pesanan' => '2026-05-25',
                'produk_kode' => 'RK-001',
                'total_harga' => 1_400_000,
                'metode_pembayaran' => 'Transfer BRI',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'id_pesanan' => 'TRX-008',
                'username' => 'ibu_mega_utama',
                'tgl_pesanan' => '2026-05-26',
                'produk_kode' => 'RTM-002',
                'total_harga' => 2_500_000,
                'metode_pembayaran' => 'Tunai',
                'status_pembayaran' => 'Lunas',
            ],
            [
                'id_pesanan' => 'TRX-009',
                'username' => 'bpk_agus_setiawan',
                'tgl_pesanan' => '2026-05-29',
                'produk_kode' => 'RTD-004',
                'total_harga' => 1_850_000,
                'metode_pembayaran' => 'Transfer Mandiri',
                'status_pembayaran' => 'Belum Bayar',
            ],
            [
                'id_pesanan' => 'TRX-010',
                'username' => 'sdr_rian_hidayat',
                'tgl_pesanan' => '2026-06-01',
                'produk_kode' => 'RTD-006',
                'total_harga' => 650_000,
                'metode_pembayaran' => 'Tunai',
                'status_pembayaran' => 'Lunas',
            ],
        ];

        foreach ($transactions as $trxData) {
            // Cari pelanggan berdasarkan username
            $pelanggan = MstPelanggan::whereHas('user', function ($q) use ($trxData) {
                $q->where('username', $trxData['username']);
            })->first();

            if (!$pelanggan) {
                continue;
            }

            // Cari produk
            $produk = MstProduk::where('kode_produk', $trxData['produk_kode'])->first();
            if (!$produk) {
                continue;
            }

            // Tentukan status pembayaran
            $statusPembayaran = 'Belum Bayar';
            $tglPembayaran = null;
            if ($trxData['status_pembayaran'] === 'Lunas') {
                $statusPembayaran = 'Lunas';
                $tglPembayaran = Carbon::parse($trxData['tgl_pesanan'])->addDay();
            } elseif (strpos($trxData['status_pembayaran'], 'DP') !== false) {
                $statusPembayaran = 'DP';
                $tglPembayaran = Carbon::parse($trxData['tgl_pesanan'])->addDay();
            }

            // Buat pesanan
            $pesanan = TrxPesanan::firstOrCreate(
                ['id_pesanan' => $trxData['id_pesanan']],
                [
                    'id_pelanggan' => $pelanggan->id_pelanggan,
                    'tgl_pesanan' => Carbon::parse($trxData['tgl_pesanan']),
                    'total_harga' => $trxData['total_harga'],
                    'ongkos_kirim' => 0,
                    'grand_total' => $trxData['total_harga'],
                    'alamat_pengiriman' => $pelanggan->alamat_lengkap ?? 'Alamat pengiriman',
                    'status_pesanan' => $statusPembayaran === 'Lunas' ? 'Selesai' : 'Diproses',
                    'status_pembayaran' => $statusPembayaran,
                    'catatan_pesanan' => null,
                ]
            );

            // Buat detail pesanan
            TrxDetailPesanan::firstOrCreate(
                [
                    'id_pesanan' => $trxData['id_pesanan'],
                    'id_produk' => $produk->id_produk,
                ],
                [
                    'nama_produk_snapshot' => $produk->nama_produk,
                    'kuantitas' => 1,
                    'harga_satuan' => $trxData['total_harga'],
                    'subtotal' => $trxData['total_harga'],
                ]
            );

            // Buat pembayaran
            if ($statusPembayaran !== 'Belum Bayar') {
                $nominalPembayaran = $trxData['total_harga'];
                $tipePembayaran = 'Pelunasan';

                if (strpos($trxData['status_pembayaran'], 'DP 50%') !== false) {
                    $nominalPembayaran = $trxData['total_harga'] * 0.5;
                    $tipePembayaran = 'DP';
                } elseif (strpos($trxData['status_pembayaran'], 'DP 30%') !== false) {
                    $nominalPembayaran = $trxData['total_harga'] * 0.3;
                    $tipePembayaran = 'DP';
                }

                TrxPembayaran::firstOrCreate(
                    [
                        'id_pesanan' => $trxData['id_pesanan'],
                        'tipe_pembayaran' => $tipePembayaran,
                    ],
                    [
                        'nominal' => $nominalPembayaran,
                        'tgl_pembayaran' => $tglPembayaran ?? Carbon::now(),
                        'status_verifikasi' => 'Diterima',
                        'catatan_admin' => 'Data otomatis di-seed dari sistem awal',
                    ]
                );
            }
        }
    }
}
