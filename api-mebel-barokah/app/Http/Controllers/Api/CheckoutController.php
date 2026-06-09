<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrxPesanan;
use App\Models\TrxDetailPesanan;
use App\Models\TrxKeranjang;
use App\Models\TrxPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'catatan_pesanan' => 'nullable|string'
        ]);

        $pelanggan = $request->user()->pelanggan;
        $cartItems = TrxKeranjang::with('produk')->where('id_pelanggan', $pelanggan->id_pelanggan)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Keranjang kosong'], 400);
        }

        try {
            DB::beginTransaction();

            $totalHarga = 0;
            $idPesanan = 'ORD-' . strtoupper(Str::random(10));

            $pesanan = TrxPesanan::create([
                'id_pesanan' => $idPesanan,
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'tgl_pesanan' => now(),
                'total_harga' => 0,
                'ongkos_kirim' => 0,
                'grand_total' => 0,
                'status_pesanan' => 'Menunggu Ongkir',
                'status_pembayaran' => 'Belum Bayar',
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan_pesanan' => $request->catatan_pesanan
            ]);

            foreach ($cartItems as $item) {
                // Cek stok kembali
                if ($item->produk->stok < $item->kuantitas) {
                    throw new \Exception("Stok {$item->produk->nama_produk} tidak mencukupi.");
                }

                $subtotal = $item->produk->harga_satuan * $item->kuantitas;
                $totalHarga += $subtotal;

                TrxDetailPesanan::create([
                    'id_pesanan' => $idPesanan,
                    'id_produk' => $item->id_produk,
                    'kuantitas' => $item->kuantitas,
                    'harga_satuan' => $item->produk->harga_satuan,
                    'subtotal' => $subtotal
                ]);

                // Kurangi stok & log
                $stokBaru = $item->produk->stok - $item->kuantitas;
                $item->produk->update(['stok' => $stokBaru]);
                
                \App\Models\TrxStok::create([
                    'id_produk' => $item->id_produk,
                    'tipe_transaksi' => 'Keluar',
                    'jumlah' => $item->kuantitas,
                    'stok_akhir' => $stokBaru,
                    'keterangan' => "Pesanan #{$idPesanan}",
                    'id_user' => null // Sistem/Mobile
                ]);
            }

            $pesanan->update([
                'total_harga' => $totalHarga,
                'grand_total' => $totalHarga // Belum termasuk ongkir
            ]);

            // Kosongkan keranjang
            TrxKeranjang::where('id_pelanggan', $pelanggan->id_pelanggan)->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Checkout berhasil. Menunggu admin menghitung ongkos kirim.',
                'data' => $pesanan
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function listPesanan(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;
        $pesanan = TrxPesanan::with('detailPesanan.produk')
                             ->where('id_pelanggan', $pelanggan->id_pelanggan)
                             ->orderBy('created_at', 'desc')
                             ->get();

        return response()->json([
            'status' => 'success',
            'data' => $pesanan
        ]);
    }

    public function uploadBuktiTransfer(Request $request, $id_pesanan)
    {
        $request->validate([
            'tipe_pembayaran' => 'required|in:DP,Pelunasan',
            'nominal' => 'required|numeric|min:1',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $pelanggan = $request->user()->pelanggan;
        $pesanan = TrxPesanan::where('id_pelanggan', $pelanggan->id_pelanggan)
                             ->where('id_pesanan', $id_pesanan)
                             ->firstOrFail();

        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $pembayaran = TrxPembayaran::create([
            'id_pesanan' => $id_pesanan,
            'tipe_pembayaran' => $request->tipe_pembayaran,
            'nominal' => $request->nominal,
            'bukti_transfer' => $path,
            'tgl_pembayaran' => now(),
            'status_verifikasi' => 'Menunggu'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Bukti transfer berhasil diunggah. Menunggu verifikasi admin.',
            'data' => $pembayaran
        ]);
    }
}
