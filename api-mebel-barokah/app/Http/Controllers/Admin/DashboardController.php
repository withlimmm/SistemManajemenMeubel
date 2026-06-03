<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MstProduk;
use App\Models\MstPelanggan;
use App\Models\TrxPesanan;
use App\Models\TrxRequestModel;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistik Kartu ──────────────────────────────
        $stats = [
            'total_produk'    => MstProduk::where('is_active', true)->count(),
            'pesanan_pending' => TrxPesanan::whereIn('status_pesanan', [
                'Menunggu Pembayaran', 'Diproses'
            ])->count(),
            'total_revenue'   => TrxPesanan::where('status_pesanan', 'Selesai')
                                    ->sum('grand_total'),
            'custom_request'  => TrxRequestModel::where('status_revisi', 'Menunggu Persetujuan')
                                    ->count(),
            'total_pelanggan' => MstPelanggan::count(),
            'stok_menipis'    => MstProduk::where('stok', '<=', 5)
                                    ->where('is_active', true)->count(),
        ];

        // ── Pesanan Terbaru ──────────────────────────────
        $pesananTerbaru = TrxPesanan::with(['pelanggan'])
            ->orderBy('tgl_pesanan', 'desc')
            ->limit(10)
            ->get();

        // ── Chart: Revenue 6 Bulan Terakhir ─────────────
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan  = now()->subMonths($i);
            $revenue = TrxPesanan::where('status_pesanan', 'Selesai')
                ->whereYear('tgl_pesanan', $bulan->year)
                ->whereMonth('tgl_pesanan', $bulan->month)
                ->sum('grand_total');
            $revenueChart[] = [
                'label'  => $bulan->translatedFormat('M Y'),
                'value'  => (float) $revenue,
            ];
        }

        // ── Status Distribusi Pesanan ────────────────────
        $statusDistribusi = TrxPesanan::selectRaw('status_pesanan, COUNT(*) as total')
            ->groupBy('status_pesanan')
            ->pluck('total', 'status_pesanan')
            ->toArray();

        return view('admin.dashboard.index', compact(
            'stats',
            'pesananTerbaru',
            'revenueChart',
            'statusDistribusi'
        ));
    }
}
