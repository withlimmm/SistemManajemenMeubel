<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrxKeranjang;
use App\Models\MstProduk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;
        if (!$pelanggan) {
            return response()->json(['message' => 'Profil pelanggan tidak ditemukan'], 404);
        }

        $cart = TrxKeranjang::with('produk')->where('id_pelanggan', $pelanggan->id_pelanggan)->get();

        $cart->transform(function ($item) {
            if ($item->produk && $item->produk->gambar) {
                $item->produk->gambar_url = asset('storage/' . $item->produk->gambar);
            }
            return $item;
        });

        return response()->json([
            'status' => 'success',
            'data' => $cart
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:mst_produk,id_produk',
            'kuantitas' => 'required|integer|min:1'
        ]);

        $pelanggan = $request->user()->pelanggan;
        if (!$pelanggan) {
            return response()->json(['message' => 'Profil pelanggan tidak ditemukan'], 404);
        }

        $produk = MstProduk::findOrFail($request->id_produk);
        
        // Cek stok
        if ($produk->stok < $request->kuantitas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok tidak mencukupi. Sisa stok: ' . $produk->stok
            ], 400);
        }

        $cartItem = TrxKeranjang::where('id_pelanggan', $pelanggan->id_pelanggan)
                                ->where('id_produk', $request->id_produk)
                                ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->kuantitas + $request->kuantitas;
            if ($produk->stok < $newQuantity) {
                return response()->json(['status' => 'error', 'message' => 'Stok tidak mencukupi untuk penambahan ini.'], 400);
            }
            $cartItem->update(['kuantitas' => $newQuantity]);
        } else {
            $cartItem = TrxKeranjang::create([
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_produk' => $request->id_produk,
                'kuantitas' => $request->kuantitas
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'data' => $cartItem
        ]);
    }

    public function remove(Request $request, $id_keranjang)
    {
        $pelanggan = $request->user()->pelanggan;
        $cartItem = TrxKeranjang::where('id_pelanggan', $pelanggan->id_pelanggan)
                                ->where('id_keranjang', $id_keranjang)
                                ->firstOrFail();
                                
        $cartItem->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Item berhasil dihapus'
        ]);
    }

    public function updateQuantity(Request $request, $id_keranjang)
    {
        $request->validate([
            'kuantitas' => 'required|integer|min:1'
        ]);

        $pelanggan = $request->user()->pelanggan;
        $cartItem = TrxKeranjang::with('produk')
                                ->where('id_pelanggan', $pelanggan->id_pelanggan)
                                ->where('id_keranjang', $id_keranjang)
                                ->firstOrFail();

        // Cek stok
        if ($cartItem->produk->stok < $request->kuantitas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok tidak mencukupi. Sisa stok: ' . $cartItem->produk->stok
            ], 400);
        }

        $cartItem->update(['kuantitas' => $request->kuantitas]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kuantitas berhasil diperbarui',
            'data' => $cartItem
        ]);
    }
}
