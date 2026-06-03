<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MstKategori;
use App\Models\MstProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * KategoriController
 *
 * Mengelola CRUD untuk data master kategori produk (mst_kategori).
 * Hanya dapat diakses oleh pengguna dengan role 'admin'.
 *
 * Route prefix : admin/kategori
 * Route name   : admin.kategori.*
 */
class KategoriController extends Controller
{
    /**
     * Tampilkan daftar semua kategori beserta jumlah produk aktif.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $kategori = MstKategori::withCount([
                        'produk as total_produk_aktif' => fn ($q) => $q->where('is_active', true),
                    ])
                    ->orderBy('nama_kategori')
                    ->paginate(15);

        return view('admin.kategori.index', compact('kategori'));
    }

    /**
     * Simpan kategori baru ke database.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:mst_kategori,nama_kategori',
            'deskripsi'     => 'nullable|string|max:500',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique'   => 'Nama kategori sudah terdaftar.',
        ]);

        $validated['slug']      = Str::slug($validated['nama_kategori']);
        $validated['is_active'] = true;

        MstKategori::create($validated);

        return back()->with('success', "Kategori \"{$validated['nama_kategori']}\" berhasil ditambahkan.");
    }

    /**
     * Perbarui data kategori yang ada.
     */
    public function update(Request $request, MstKategori $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => "required|string|max:100|unique:mst_kategori,nama_kategori,{$kategori->id_kategori},id_kategori",
            'deskripsi'     => 'nullable|string|max:500',
            'is_active'     => 'boolean',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan oleh kategori lain.',
        ]);

        $validated['slug']      = Str::slug($validated['nama_kategori']);
        $validated['is_active'] = $request->boolean('is_active');

        $kategori->update($validated);

        return back()->with('success', "Kategori \"{$validated['nama_kategori']}\" berhasil diperbarui.");
    }

    /**
     * Hapus kategori.
     * Kategori tidak dapat dihapus jika masih memiliki produk aktif.
     */
    public function destroy(MstKategori $kategori)
    {
        $punya_produk_aktif = $kategori->produk()->where('is_active', true)->exists();

        if ($punya_produk_aktif) {
            return back()->with('error', "Kategori \"{$kategori->nama_kategori}\" tidak bisa dihapus karena masih memiliki produk aktif.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return back()->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
