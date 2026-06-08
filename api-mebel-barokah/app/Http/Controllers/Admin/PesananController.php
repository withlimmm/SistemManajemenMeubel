<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrxPesanan;
use Illuminate\Http\Request;

/**
 * PesananController
 *
 * Mengelola tampilan dan pembaruan status transaksi pesanan pelanggan (trx_pesanan).
 * Admin dapat memfilter, mencari, mengubah status, mengonfirmasi pembayaran,
 * dan mengekspor data ke file CSV.
 *
 * Route prefix : admin/pesanan
 * Route name   : admin.pesanan.*
 */
class PesananController extends Controller
{
    /**
     * Daftar status pesanan sesuai ENUM pada kolom `status_pesanan`.
     * Urutan ini mencerminkan alur operasional UD. Barokah.
     */
    private const STATUS_PESANAN = [
        'Menunggu Ongkir',
        'Menunggu Pembayaran',
        'Diproses',
        'Dikirim',
        'Selesai',
        'Dibatalkan',
    ];

    /**
     * Tampilkan daftar pesanan dengan filter pencarian, status, dan periode waktu.
     *
     * Query params yang didukung:
     *   - search  : cari berdasarkan ID pesanan atau nama pelanggan
     *   - status  : filter status pesanan
     *   - periode : periode hari ke belakang (7, 30, 90, atau 'all')
     */
    public function index(Request $request)
    {
        $query = TrxPesanan::with('pelanggan')->orderBy('tgl_pesanan', 'desc');

        // Filter: pencarian ID pesanan atau nama pelanggan
        if ($request->filled('search')) {
            $kata = $request->search;
            $query->where(function ($q) use ($kata) {
                $q->where('id_pesanan', 'like', "%{$kata}%")
                  ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_lengkap', 'like', "%{$kata}%"));
            });
        }

        // Filter: status pesanan
        if ($request->filled('status') && in_array($request->status, self::STATUS_PESANAN)) {
            $query->where('status_pesanan', $request->status);
        }

        // Filter: periode waktu (default: 30 hari terakhir)
        $periode = $request->get('periode', '30');
        if ($periode !== 'all') {
            $query->where('tgl_pesanan', '>=', now()->subDays((int) $periode));
        }

        $pesanan = $query->paginate(15)->withQueryString();

        return view('admin.pesanan.index', [
            'pesanan'       => $pesanan,
            'statusPesanan' => self::STATUS_PESANAN,
            'filterStatus'  => $request->get('status', ''),
            'filterPeriode' => $periode,
            'filterSearch'  => $request->get('search', ''),
        ]);
    }

    /**
     * Tampilkan detail pesanan lengkap beserta item yang dipesan.
     */
    public function show(TrxPesanan $pesanan)
    {
        $pesanan->load(['pelanggan.user', 'detailPesanan.produk', 'requestModel', 'riwayatPembayaran']);

        return view('admin.pesanan.show', [
            'pesanan'       => $pesanan,
            'statusPesanan' => self::STATUS_PESANAN,
        ]);
    }

    /**
     * Perbarui status pesanan.
     * Validasi memastikan hanya status yang valid yang dapat diset.
     */
    public function updateStatus(Request $request, TrxPesanan $pesanan)
    {
        $request->validate([
            'status_pesanan' => 'required|in:' . implode(',', self::STATUS_PESANAN),
        ], [
            'status_pesanan.required' => 'Status pesanan wajib dipilih.',
            'status_pesanan.in'       => 'Status pesanan tidak valid.',
        ]);

        $pesanan->update(['status_pesanan' => $request->status_pesanan]);

        return back()->with('success', "Status pesanan #{$pesanan->id_pesanan} berhasil diubah menjadi \"{$request->status_pesanan}\".");
    }

    /**
     * Update Ongkos Kirim untuk pesanan baru.
     */
    public function updateOngkir(Request $request, TrxPesanan $pesanan)
    {
        $request->validate([
            'ongkos_kirim' => 'required|numeric|min:0'
        ]);

        $grandTotal = $pesanan->total_harga + $request->ongkos_kirim;

        $pesanan->update([
            'ongkos_kirim' => $request->ongkos_kirim,
            'grand_total' => $grandTotal,
            'status_pesanan' => 'Menunggu Pembayaran'
        ]);

        return back()->with('success', "Ongkos kirim pesanan #{$pesanan->id_pesanan} berhasil diset.");
    }

    public function konfirmasiPembayaran(TrxPesanan $pesanan)
    {
        $pesanan->update([
            'status_pembayaran' => 'Lunas',
            'tgl_pembayaran'    => now(),
        ]);

        return back()->with('success', "Pembayaran pesanan #{$pesanan->id_pesanan} berhasil dikonfirmasi sebagai Lunas.");
    }

    /**
     * Input pembayaran manual oleh Admin (Kasir / COD).
     */
    public function inputPembayaranManual(Request $request, TrxPesanan $pesanan)
    {
        $request->validate([
            'tipe_pembayaran' => 'required|in:DP,Pelunasan,Lunas',
            'nominal'         => 'required|numeric|min:1',
            'catatan_admin'   => 'nullable|string'
        ]);

        // Buat record pembayaran
        $pesanan->riwayatPembayaran()->create([
            'tipe_pembayaran'   => $request->tipe_pembayaran,
            'nominal'           => $request->nominal,
            'tgl_pembayaran'    => now(),
            'status_verifikasi' => 'Diterima',
            'catatan_admin'     => $request->catatan_admin ?: 'Input manual oleh Admin (Cash/COD)'
        ]);

        // Update status pesanan
        if ($request->tipe_pembayaran === 'DP') {
            $pesanan->update([
                'status_pembayaran' => 'DP',
                'jumlah_dp'         => $pesanan->jumlah_dp + $request->nominal,
                'status_pesanan'    => $pesanan->status_pesanan === 'Menunggu Pembayaran' ? 'Diproses' : $pesanan->status_pesanan
            ]);
        } else {
            // Pelunasan atau Lunas
            $pesanan->update([
                'status_pembayaran' => 'Lunas',
                'tgl_pembayaran'    => now()
            ]);
            
            if ($pesanan->status_pesanan === 'Menunggu Pembayaran') {
                $pesanan->update(['status_pesanan' => 'Diproses']);
            }
        }

        return back()->with('success', "Pembayaran manual sebesar Rp " . number_format($request->nominal, 0, ',', '.') . " berhasil ditambahkan.");
    }

    /**
     * Verifikasi bukti transfer yang diunggah pelanggan (Sistem DP/Lunas)
     */
    public function verifikasiPembayaran(Request $request, \App\Models\TrxPembayaran $pembayaran)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:Diterima,Ditolak',
            'catatan_admin' => 'nullable|string'
        ]);

        $pembayaran->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_admin' => $request->catatan_admin
        ]);

        if ($request->status_verifikasi === 'Diterima') {
            $pesanan = $pembayaran->pesanan;
            
            if ($pembayaran->tipe_pembayaran === 'DP') {
                $pesanan->update([
                    'status_pembayaran' => 'DP',
                    'jumlah_dp' => $pesanan->jumlah_dp + $pembayaran->nominal,
                    'status_pesanan' => 'Diproses'
                ]);
            } else {
                $pesanan->update([
                    'status_pembayaran' => 'Lunas',
                    'tgl_pembayaran' => now()
                ]);
                
                // If it was just waiting for payment, move it to processed
                if ($pesanan->status_pesanan === 'Menunggu Pembayaran') {
                    $pesanan->update(['status_pesanan' => 'Diproses']);
                }
            }
        }

        return back()->with('success', "Pembayaran berhasil diverifikasi.");
    }

    /**
     * Ekspor seluruh data pesanan ke file CSV (kompatibel dengan Microsoft Excel).
     * BOM UTF-8 disertakan agar karakter Indonesia terbaca dengan benar di Excel.
     */
    public function exportCsv()
    {
        $pesanan  = TrxPesanan::with('pelanggan')->orderBy('tgl_pesanan', 'desc')->get();
        $namaFile = 'pesanan_udbarokah_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ];

        $callback = function () use ($pesanan) {
            $handle = fopen('php://output', 'w');

            // BOM untuk kompatibilitas Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($handle, [
                'ID Pesanan', 'Nama Pelanggan', 'No. WhatsApp',
                'Tanggal Pesan', 'Total Harga', 'Ongkos Kirim',
                'Grand Total', 'Status Pesanan', 'Status Pembayaran',
            ]);

            foreach ($pesanan as $p) {
                fputcsv($handle, [
                    $p->id_pesanan,
                    $p->pelanggan?->nama_lengkap ?? '-',
                    $p->pelanggan?->no_whatsapp ?? '-',
                    $p->tgl_pesanan->format('d/m/Y H:i'),
                    $p->total_harga,
                    $p->ongkos_kirim,
                    $p->grand_total,
                    $p->status_pesanan,
                    $p->status_pembayaran,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
