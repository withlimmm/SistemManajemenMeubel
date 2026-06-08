<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrxPesanan;
use App\Models\TrxPembayaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $query = TrxPesanan::with(['pelanggan', 'riwayatPembayaran' => function($q) {
                $q->where('status_verifikasi', 'Diterima');
            }])
            ->whereYear('tgl_pesanan', $tahun)
            ->whereMonth('tgl_pesanan', $bulan);

        if ($request->has('status') && $request->status != '') {
            $query->where('status_pesanan', $request->status);
        }

        $pesanan = $query->orderBy('tgl_pesanan', 'desc')->get();

        $pesananBulanIni = TrxPesanan::with(['riwayatPembayaran' => function($q) {
                $q->where('status_verifikasi', 'Diterima');
            }])
            ->whereYear('tgl_pesanan', $tahun)
            ->whereMonth('tgl_pesanan', $bulan)
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->get();

        $totalOmzet = $pesananBulanIni->sum('grand_total');
        
        $uangMasukDariPesananBulanIni = $pesananBulanIni->sum(function($p) {
            return $p->riwayatPembayaran->sum('nominal');
        });
        
        $piutang = max(0, $totalOmzet - $uangMasukDariPesananBulanIni);

        $uangMasuk = TrxPembayaran::whereYear('tgl_pembayaran', $tahun)
            ->whereMonth('tgl_pembayaran', $bulan)
            ->where('status_verifikasi', 'Diterima')
            ->sum('nominal');

        $totalRevenue = $pesanan->where('status_pesanan', 'Selesai')->sum('grand_total'); // Masih disertakan untuk backward compatibility

        return view('admin.laporan.index', compact('pesanan', 'bulan', 'tahun', 'totalRevenue', 'totalOmzet', 'uangMasuk', 'piutang'));
    }

    public function exportPdf(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $query = TrxPesanan::with(['pelanggan', 'riwayatPembayaran' => function($q) {
                $q->where('status_verifikasi', 'Diterima');
            }])
            ->whereYear('tgl_pesanan', $tahun)
            ->whereMonth('tgl_pesanan', $bulan);

        if ($request->has('status') && $request->status != '') {
            $query->where('status_pesanan', $request->status);
        }

        $pesanan = $query->orderBy('tgl_pesanan', 'desc')->get();
        
        $pesananBulanIni = TrxPesanan::with(['riwayatPembayaran' => function($q) {
                $q->where('status_verifikasi', 'Diterima');
            }])
            ->whereYear('tgl_pesanan', $tahun)
            ->whereMonth('tgl_pesanan', $bulan)
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->get();

        $totalOmzet = $pesananBulanIni->sum('grand_total');
        $uangMasukDariPesananBulanIni = $pesananBulanIni->sum(function($p) {
            return $p->riwayatPembayaran->sum('nominal');
        });
        $piutang = max(0, $totalOmzet - $uangMasukDariPesananBulanIni);

        $uangMasuk = TrxPembayaran::whereYear('tgl_pembayaran', $tahun)
            ->whereMonth('tgl_pembayaran', $bulan)
            ->where('status_verifikasi', 'Diterima')
            ->sum('nominal');

        $totalRevenue = $pesanan->where('status_pesanan', 'Selesai')->sum('grand_total');

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('pesanan', 'bulan', 'tahun', 'totalRevenue', 'totalOmzet', 'uangMasuk', 'piutang'));
        
        return $pdf->download("Laporan_Penjualan_{$tahun}_{$bulan}.pdf");
    }
}
