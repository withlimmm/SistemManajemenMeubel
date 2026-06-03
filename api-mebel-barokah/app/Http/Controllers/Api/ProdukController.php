<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MstProduk;
use App\Models\MstKategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Get semua produk dengan filter
     */
    public function index(Request $request)
    {
        $query = MstProduk::with('kategori')->where('is_active', true);

        if ($request->has('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        if ($request->has('q')) {
            $query->where('nama_produk', 'like', '%' . $request->q . '%');
        }

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        
        $produk = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'status' => 'success',
            'data' => $produk->items(),
            'meta' => [
                'current_page' => $produk->currentPage(),
                'per_page' => $produk->perPage(),
                'total' => $produk->total(),
                'last_page' => $produk->lastPage(),
            ]
        ]);
    }

    /**
     * Get produk berdasarkan ID
     */
    public function show($id)
    {
        $produk = MstProduk::with('kategori')->find($id);
        
        if (!$produk) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $produk
        ]);
    }

    /**
     * Get semua kategori
     */
    public function kategori()
    {
        $kategori = MstKategori::where('is_active', true)->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $kategori
        ]);
    }

    /**
     * Get kategori berdasarkan ID
     */
    public function kategoriShow($id)
    {
        $kategori = MstKategori::find($id);
        
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kategori
        ]);
    }

    /**
     * Get produk berdasarkan kategori
     */
    public function produkByKategori($idKategori)
    {
        $kategori = MstKategori::find($idKategori);
        
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $produk = MstProduk::where('id_kategori', $idKategori)
                           ->where('is_active', true)
                           ->get();

        return response()->json([
            'status' => 'success',
            'data' => $produk
        ]);
    }

    /**
     * Search produk
     */
    public function search(Request $request)
    {
        $keyword = $request->get('q', '');
        
        if (empty($keyword)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Keyword pencarian tidak boleh kosong'
            ], 400);
        }

        $produk = MstProduk::where('is_active', true)
                           ->where(function($query) use ($keyword) {
                               $query->where('nama_produk', 'like', "%$keyword%")
                                     ->orWhere('kode_produk', 'like', "%$keyword%")
                                     ->orWhere('deskripsi_produk', 'like', "%$keyword%");
                           })
                           ->with('kategori')
                           ->get();

        return response()->json([
            'status' => 'success',
            'data' => $produk
        ]);
    }
}
