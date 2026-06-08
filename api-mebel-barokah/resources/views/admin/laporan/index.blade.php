@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('breadcrumb-parent', 'Laporan')
@section('breadcrumb', 'Penjualan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Penjualan</h1>
        <p class="page-subtitle">Filter pesanan berdasarkan bulan dan ekspor ke PDF.</p>
    </div>
    <a href="{{ route('admin.laporan.pdf', request()->all()) }}" class="btn-primary" target="_blank">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg>
        Export PDF
    </a>
</div>

<div class="card" style="margin-bottom: 1.5rem">
    <div style="padding: 1.25rem;">
        <form method="GET" action="{{ route('admin.laporan.index') }}" style="display: flex; gap: 1rem; align-items: flex-end;">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-control" style="width: 150px">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-control" style="width: 120px">
                    @foreach(range(date('Y')-2, date('Y')) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" style="width: 180px">
                    <option value="">Semua Status</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai (Revenue)</option>
                    <option value="Menunggu Pembayaran" {{ request('status') == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                </select>
            </div>

            <button type="submit" class="btn-secondary">Tampilkan</button>
        </form>
    </div>
</div>

<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem">
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--blue-600)">
        <div style="color:var(--text-muted); font-size:.85rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Total Omzet (Pesanan Masuk)
        </div>
        <div style="font-size: 1.8rem; font-weight:700; color:var(--text-main)">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
    </div>
    
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--green-600)">
        <div style="color:var(--text-muted); font-size:.85rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            Uang Tunai Masuk (DP+Lunas)
        </div>
        <div style="font-size: 1.8rem; font-weight:700; color:var(--green-700)">Rp {{ number_format($uangMasuk, 0, ',', '.') }}</div>
    </div>
    
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--red-600)">
        <div style="color:var(--text-muted); font-size:.85rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Piutang (Sisa Tagihan)
        </div>
        <div style="font-size: 1.8rem; font-weight:700; color:var(--red-600)">Rp {{ number_format($piutang, 0, ',', '.') }}</div>
    </div>
</div>

<div class="card">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:center;">
        <span class="section-title">Hasil Data (Pendapatan Diakui/Selesai: Rp {{ number_format($totalRevenue, 0, ',', '.') }})</span>
        <span class="badge badge-primary">{{ $pesanan->count() }} Pesanan</span>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status Pesanan</th>
                <th>Status Bayar</th>
                <th>Total Tagihan</th>
                <th>Terbayar</th>
                <th>Sisa Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $p)
            @php
                $terbayar = $p->riwayatPembayaran->sum('nominal');
                $sisa = max(0, $p->grand_total - $terbayar);
            @endphp
            <tr>
                <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                <td><span style="font-family:monospace;font-weight:600">#{{ $p->id_pesanan }}</span></td>
                <td>{{ $p->pelanggan?->nama_lengkap ?? '-' }}</td>
                <td>
                    <span class="badge {{ $p->status_pesanan == 'Selesai' ? 'badge-success' : 'badge-secondary' }}">
                        {{ $p->status_pesanan }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $p->status_pembayaran == 'Lunas' ? 'badge-success' : ($p->status_pembayaran == 'DP' ? 'badge-warning' : 'badge-secondary') }}" style="font-size:0.75rem">
                        {{ $p->status_pembayaran }}
                    </span>
                </td>
                <td style="font-weight:600">Rp {{ number_format($p->grand_total, 0, ',', '.') }}</td>
                <td style="color:var(--green-700)">Rp {{ number_format($terbayar, 0, ',', '.') }}</td>
                <td style="color:var(--red-600); font-weight:600">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:var(--text-muted);padding:2rem;">Tidak ada pesanan di bulan/tahun ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
