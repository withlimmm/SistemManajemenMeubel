<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MstProduk;
use App\Models\TrxStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index()
    {
        $riwayat = TrxStok::with(['produk', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        $produk = MstProduk::where('is_active', true)->get();

        return view('admin.stok.index', compact('riwayat', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:mst_produk,id_produk',
            'tipe_transaksi' => 'required|in:Masuk,Keluar,Penyesuaian',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255'
        ]);

        try {
            DB::beginTransaction();

            $produk = MstProduk::findOrFail($request->id_produk);
            
            $stokLama = $produk->stok;
            $jumlah = $request->jumlah;
            
            if ($request->tipe_transaksi == 'Masuk') {
                $stokBaru = $stokLama + $jumlah;
            } elseif ($request->tipe_transaksi == 'Keluar') {
                $stokBaru = $stokLama - $jumlah;
                if ($stokBaru < 0) {
                    throw new \Exception('Stok tidak boleh minus!');
                }
            } else {
                // Penyesuaian menimpa stok lama
                $stokBaru = $jumlah;
            }

            $produk->update(['stok' => $stokBaru]);

            TrxStok::create([
                'id_produk' => $produk->id_produk,
                'tipe_transaksi' => $request->tipe_transaksi,
                'jumlah' => $jumlah,
                'stok_akhir' => $stokBaru,
                'keterangan' => $request->keterangan,
                'id_user' => session('user_id')
            ]);

            DB::commit();

            return redirect()->route('admin.stok.index')->with('success', 'Stok berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
