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

<div class="card">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:center;">
        <span class="section-title">Hasil Data (Total Pendapatan Selesai: Rp {{ number_format($totalRevenue, 0, ',', '.') }})</span>
        <span class="badge badge-primary">{{ $pesanan->count() }} Pesanan</span>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $p)
            <tr>
                <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                <td><span style="font-family:monospace;font-weight:600">#{{ $p->id_pesanan }}</span></td>
                <td>{{ $p->pelanggan?->nama_lengkap ?? '-' }}</td>
                <td>
                    <span class="badge {{ $p->status_pesanan == 'Selesai' ? 'badge-success' : 'badge-secondary' }}">
                        {{ $p->status_pesanan }}
                    </span>
                </td>
                <td style="font-weight:600">Rp {{ number_format($p->grand_total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:var(--text-muted);padding:2rem;">Tidak ada pesanan di bulan/tahun ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
