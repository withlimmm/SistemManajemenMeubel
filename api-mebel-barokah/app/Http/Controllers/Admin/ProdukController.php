<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MstKategori;
use App\Models\MstProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ProdukController
 *
 * Mengelola CRUD produk mebel (mst_produk) termasuk upload gambar,
 * filter pencarian berdasarkan kategori & jenis kayu, dan pagination.
 *
 * Route prefix : admin/produk
 * Route name   : admin.produk.*
 */
class ProdukController extends Controller
{
    /**
     * Daftar jenis kayu yang tersedia di UD. Barokah Jatiroto, Wonogiri.
     * Digunakan sebagai pilihan dropdown pada form tambah/edit produk.
     */
    private const DAFTAR_KAYU = [
        'Kayu Jati',
        'Kayu Jati Solid',
        'Kayu Jati Premium',
        'Kayu Jati Tua',
        'Kayu Jati Perhutani',
        'Kayu Jati Kampung',
        'Kayu Jati Grade A',
        'Kayu Jati Akasia',
        'Kayu Jati (Mentah)',
        'Kayu Jati Kaca',
        'Kayu Mahoni',
        'Kayu Sungkai',
        'Kayu Pinus',
        'Kayu Sono Keling',
        'Kayu Meranti',
        'Kayu Mindi',
        'Kayu Akasia',
    ];

    /**
     * Tampilkan halaman daftar produk dengan filter & pencarian.
     *
     * Query params yang didukung:
     *   - search       : pencarian nama produk atau kode produk
     *   - id_kategori  : filter berdasarkan kategori
     *   - kualitas_kayu: filter berdasarkan jenis kayu
     */
    public function index(Request $request)
    {
        // Data untuk dropdown filter
        $daftarKategori = MstKategori::where('is_active', true)->orderBy('nama_kategori')->get();
        $daftarKayu     = self::DAFTAR_KAYU;

        // Query dasar: produk aktif dengan relasi kategori
        $query = MstProduk::with('kategori')->where('is_active', true);

        // Filter: pencarian nama atau kode produk
        if ($request->filled('search')) {
            $kata = $request->search;
            $query->where(function ($q) use ($kata) {
                $q->where('nama_produk', 'like', "%{$kata}%")
                  ->orWhere('kode_produk', 'like', "%{$kata}%");
            });
        }

        // Filter: kategori
        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        // Filter: jenis kayu
        if ($request->filled('kualitas_kayu')) {
            $query->where('kualitas_kayu', $request->kualitas_kayu);
        }

        $produk = $query->orderBy('nama_produk')->paginate(10)->withQueryString();

        // Statistik ringkasan
        $statTotalProduk = MstProduk::where('is_active', true)->count();
        $statStokMenipis = MstProduk::where('is_active', true)->where('stok', '<=', 5)->count();

        return view('admin.produk.index', compact(
            'produk',
            'daftarKategori',
            'daftarKayu',
            'statTotalProduk',
            'statStokMenipis',
        ));
    }

    /**
     * Simpan produk baru ke database.
     * Kode produk di-generate otomatis dengan format PRD-XXX.
     */
    public function store(Request $request)
    {
        $validated = $this->validasiProduk($request);

        $validated['kode_produk'] = $this->generateKodeProduk();
        $validated['is_active']   = true;

        // Upload gambar ke storage/public/produk/
        if ($request->hasFile('gambar_produk')) {
            $validated['gambar_produk'] = $request->file('gambar_produk')
                ->store('produk', 'public');
        }

        $produk = MstProduk::create($validated);

        // Log stok awal
        if ($produk->stok > 0) {
            \App\Models\TrxStok::create([
                'id_produk' => $produk->id_produk,
                'tipe_transaksi' => 'Masuk',
                'jumlah' => $produk->stok,
                'stok_akhir' => $produk->stok,
                'keterangan' => 'Stok Awal Produk Baru',
                'id_user' => session('user_id')
            ]);
        }

        return redirect()->route('admin.produk.index')->with('success', "Produk \"{$validated['nama_produk']}\" berhasil ditambahkan.");
    }

    /**
     * Perbarui data produk.
     * Gambar lama dihapus dari storage jika ada gambar baru yang diunggah.
     */
    public function update(Request $request, MstProduk $produk)
    {
        $validated = $this->validasiProduk($request, forUpdate: true);

        // Ganti gambar jika ada file baru
        if ($request->hasFile('gambar_produk')) {
            if ($produk->gambar_produk) {
                Storage::disk('public')->delete($produk->gambar_produk);
            }
            $validated['gambar_produk'] = $request->file('gambar_produk')
                ->store('produk', 'public');
        } else {
            // Mencegah nilai null menimpa gambar yang sudah ada saat update tanpa ganti foto
            unset($validated['gambar_produk']);
        }

        // Jangan update stok dari form update (stok diupdate via StokController)
        unset($validated['stok']);

        $produk->update($validated);

        return redirect()->route('admin.produk.index')->with('success', "Produk \"{$produk->nama_produk}\" berhasil diperbarui.");
    }

    /**
     * Nonaktifkan produk (soft-delete menggunakan flag is_active).
     * Data tidak dihapus dari database untuk menjaga integritas histori pesanan.
     */
    public function destroy(MstProduk $produk)
    {
        $produk->update(['is_active' => false]);

        return redirect()->route('admin.produk.index')->with('success', "Produk \"{$produk->nama_produk}\" berhasil dinonaktifkan.");
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    /**
     * Validasi input form produk.
     * Parameter $forUpdate: jika true, field gambar bersifat opsional.
     */
    private function validasiProduk(Request $request, bool $forUpdate = false): array
    {
        return $request->validate([
            'nama_produk'      => 'required|string|max:200',
            'id_kategori'      => 'required|exists:mst_kategori,id_kategori',
            'kualitas_kayu'    => 'required|string|max:100',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'deskripsi_produk' => 'nullable|string|max:2000',
            'dimensi'          => 'nullable|string|max:100',
            'berat_kg'         => 'nullable|numeric|min:0',
            'gambar_produk'    => ($forUpdate ? 'nullable' : 'nullable') . '|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'nama_produk.required'   => 'Nama produk wajib diisi.',
            'id_kategori.required'   => 'Kategori wajib dipilih.',
            'id_kategori.exists'     => 'Kategori yang dipilih tidak valid.',
            'kualitas_kayu.required' => 'Jenis kayu wajib dipilih.',
            'harga.required'         => 'Harga wajib diisi.',
            'harga.min'              => 'Harga tidak boleh bernilai negatif.',
            'stok.required'          => 'Stok wajib diisi.',
            'stok.min'               => 'Stok tidak boleh bernilai negatif.',
            'gambar_produk.image'    => 'File harus berupa gambar.',
            'gambar_produk.mimes'    => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar_produk.max'      => 'Ukuran gambar maksimal 5 MB.',
        ]);
    }

    /**
     * Generate kode produk unik secara otomatis (format: PRD-001, PRD-002, dst).
     */
    private function generateKodeProduk(): string
    {
        $kode_terakhir = MstProduk::orderBy('id_produk', 'desc')->value('kode_produk');

        if (! $kode_terakhir) {
            return 'PRD-001';
        }

        // Ambil nomor urut dari format PRD-XXX
        $nomor = (int) substr($kode_terakhir, 4);

        return 'PRD-' . str_pad($nomor + 1, 3, '0', STR_PAD_LEFT);
    }
}
