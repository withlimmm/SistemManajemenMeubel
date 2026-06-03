<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrxRequestModel;
use Illuminate\Http\Request;

/**
 * RequestModelController
 *
 * Mengelola permintaan furnitur custom dari pelanggan (trx_request_model).
 * Ditampilkan sebagai papan Kanban yang dikelompokkan berdasarkan status revisi.
 *
 * Route prefix : admin/request-custom
 * Route name   : admin.request-custom.*
 */
class RequestModelController extends Controller
{
    /**
     * Urutan kolom Kanban sesuai alur review UD. Barokah.
     * Urutan ini juga digunakan untuk validasi status yang diizinkan.
     */
    private const URUTAN_STATUS = [
        'Menunggu Persetujuan',
        'Revisi',
        'Disetujui',
        'Ditolak',
    ];

    private const STATUS_PRODUKSI = [
        'Menunggu Produksi',
        'Pembahanan/Pemotongan',
        'Perakitan',
        'Finishing',
        'Siap Kirim',
        'Selesai'
    ];

    /**
     * Tampilkan papan Kanban request custom, dikelompokkan per status revisi.
     * Setiap kolom Kanban berisi koleksi request dengan status tersebut.
     */
    public function index()
    {
        $semuaRequest = TrxRequestModel::with('pelanggan')
                                       ->orderBy('tgl_request', 'desc')
                                       ->get();

        // Kelompokkan berdasarkan status untuk tampilan Kanban (4 kolom)
        $kanban = collect(self::URUTAN_STATUS)
            ->mapWithKeys(function ($status) use ($semuaRequest) {
                return [
                    $status => $semuaRequest->where('status_revisi', $status)->values(),
                ];
            });

        $statusOptions = self::URUTAN_STATUS;

        return view('admin.request-custom.index', compact('kanban', 'statusOptions'));
    }

    /**
     * Tampilkan detail satu request custom beserta relasi pelanggan dan pesanan.
     */
    public function show(TrxRequestModel $requestModel)
    {
        $requestModel->load(['pelanggan.user', 'pesanan.detailPesanan']);

        $statusOptions = self::URUTAN_STATUS;
        $statusProduksi = self::STATUS_PRODUKSI;

        return view('admin.request-custom.show', compact('requestModel', 'statusOptions', 'statusProduksi'));
    }

    /**
     * Perbarui status revisi request custom.
     * Admin juga dapat menambahkan catatan review dan estimasi harga.
     */
    public function updateStatus(Request $request, TrxRequestModel $requestModel)
    {
        $request->validate([
            'status_revisi'  => 'required|in:' . implode(',', self::URUTAN_STATUS),
            'catatan_admin'  => 'nullable|string|max:1000',
            'estimasi_harga' => 'nullable|numeric|min:0',
        ], [
            'status_revisi.required' => 'Status revisi wajib dipilih.',
            'status_revisi.in'       => 'Status revisi tidak valid.',
            'estimasi_harga.min'     => 'Estimasi harga tidak boleh negatif.',
        ]);

        $requestModel->update(
            $request->only(['status_revisi', 'catatan_admin', 'estimasi_harga'])
        );

        return back()->with('success', "Status request #{$requestModel->id_request} berhasil diubah menjadi \"{$request->status_revisi}\".");
    }

    /**
     * Perbarui tahapan produksi untuk custom order (Pembahanan, Perakitan, dll)
     */
    public function updateProduksi(Request $request, TrxRequestModel $requestModel)
    {
        $request->validate([
            'status_produksi' => 'required|in:' . implode(',', self::STATUS_PRODUKSI),
        ]);

        $requestModel->update([
            'status_produksi' => $request->status_produksi
        ]);

        return back()->with('success', "Status produksi request #{$requestModel->id_request} diperbarui ke \"{$request->status_produksi}\".");
    }
}
