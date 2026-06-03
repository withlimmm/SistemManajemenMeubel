@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>
    /* ── Page Header ─────────────────────────────────── */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .page-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -.03em;
    }
    .page-subtitle {
        font-size: .875rem;
        color: var(--text-secondary);
        margin-top: .25rem;
    }

    .btn-export {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .6rem 1.1rem;
        background: var(--green-800);
        color: white;
        border: none;
        border-radius: var(--radius);
        font-size: .845rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-export:hover {
        background: var(--green-900);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(26,58,42,.25);
    }

    /* ── Stat Cards ───────────────────────────────────── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp .35s ease both;
    }
    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    @keyframes fadeInUp {
        from { opacity:0; transform: translateY(12px); }
        to   { opacity:1; transform: translateY(0); }
    }
    .stat-card:nth-child(1){ animation-delay: .05s; }
    .stat-card:nth-child(2){ animation-delay: .1s; }
    .stat-card:nth-child(3){ animation-delay: .15s; }
    .stat-card:nth-child(4){ animation-delay: .2s; }

    .stat-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: .75rem;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stat-badge {
        font-size: .72rem;
        font-weight: 600;
        padding: .2rem .5rem;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: .2rem;
    }
    .badge-up   { background: var(--green-100); color: var(--green-700); }
    .badge-down { background: var(--red-100); color: var(--red-500); }
    .badge-new  { background: var(--purple-100); color: var(--purple-500); }

    .stat-label {
        font-size: .72rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--text-muted);
        margin-bottom: .3rem;
    }
    .stat-value {
        font-size: 1.65rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -.03em;
        line-height: 1;
    }

    /* ── Table Section ────────────────────────────────── */
    .section-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        animation: fadeInUp .4s .25s ease both;
    }
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid var(--border);
    }
    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    .view-all-link {
        font-size: .82rem;
        color: var(--green-700);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }
    .view-all-link:hover { color: var(--green-900); }

    /* Table */
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    .data-table thead th {
        padding: .7rem 1.5rem;
        text-align: left;
        font-size: .7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-muted);
        background: var(--bg-page);
        border-bottom: 1px solid var(--border);
    }
    .data-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }
    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: var(--bg-page); }
    .data-table tbody td {
        padding: .875rem 1.5rem;
        font-size: .875rem;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .order-id {
        font-family: 'Inter', monospace;
        font-size: .82rem;
        font-weight: 600;
        color: var(--text-secondary);
    }
    .customer-name { font-weight: 500; }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: .25rem .65rem;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 600;
    }
    .status-warning  { background: var(--amber-100); color: #92400e; }
    .status-info     { background: var(--blue-100); color: #1e40af; }
    .status-primary  { background: var(--purple-100); color: #5b21b6; }
    .status-success  { background: var(--green-100); color: #166534; }
    .status-danger   { background: var(--red-100); color: #991b1b; }

    /* Action menu */
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-muted);
        padding: .3rem .4rem;
        border-radius: var(--radius-sm);
        transition: var(--transition);
        font-size: 1.1rem;
        line-height: 1;
    }
    .action-btn:hover { background: var(--bg-page); color: var(--text-primary); }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        color: var(--text-muted);
    }
    .empty-state svg { margin-bottom: .75rem; opacity: .5; }
    .empty-state p { font-size: .875rem; }
</style>
@endpush

@section('content')

{{-- ── Page Header ──────────────────────────────────────────── --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Overview</h1>
        <p class="page-subtitle">Here is the summary of your furniture business today.</p>
    </div>
    <a href="{{ route('admin.laporan.pdf', ['bulan' => date('m'), 'tahun' => date('Y')]) }}" class="btn-export" target="_blank" id="btn-export-report">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export Report
    </a>
</div>

{{-- ── Stat Cards ────────────────────────────────────────────── --}}
<div class="stat-grid">

    {{-- Total Produk --}}
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background:#f0fdf4;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            </div>
            <span class="stat-badge badge-up">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                12%
            </span>
        </div>
        <div class="stat-label">Total Products</div>
        <div class="stat-value">{{ number_format($stats['total_produk']) }}</div>
    </div>

    {{-- Pesanan Pending --}}
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background:#fff7ed;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 001.95-1.57L23 6H6"/></svg>
            </div>
            <span class="stat-badge badge-down">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>
                3%
            </span>
        </div>
        <div class="stat-label">Pending Orders</div>
        <div class="stat-value">{{ number_format($stats['pesanan_pending']) }}</div>
    </div>

    {{-- Total Revenue --}}
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background:#faf5ff;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            </div>
            <span class="stat-badge badge-up">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                24%
            </span>
        </div>
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value" style="font-size:1.25rem;">
            @php
                $rev = $stats['total_revenue'];
                $display = $rev >= 1000000 ? 'Rp ' . number_format($rev/1000000, 1) . 'M' : 'Rp ' . number_format($rev, 0, ',', '.');
            @endphp
            {{ $display }}
        </div>
    </div>

    {{-- Custom Request --}}
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background:#fdf2f8;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#be185d" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </div>
            <span class="stat-badge badge-new">New</span>
        </div>
        <div class="stat-label">Custom Requests</div>
        <div class="stat-value">{{ number_format($stats['custom_request']) }}</div>
    </div>

</div>

{{-- ── Chart & Tables Row ───────────────────────────────────── --}}
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">

    {{-- Revenue Chart --}}
    <div class="section-card" style="animation: fadeInUp .4s .2s ease both;">
        <div class="section-header">
            <h2 class="section-title">Tren Pendapatan (6 Bulan Terakhir)</h2>
        </div>
        <div style="padding: 1.5rem; height: 320px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    {{-- Top Products / Order Status --}}
    <div class="section-card" style="animation: fadeInUp .4s .25s ease both;">
        <div class="section-header">
            <h2 class="section-title">Distribusi Pesanan</h2>
        </div>
        <div style="padding: 1.5rem; height: 320px; display: flex; align-items: center; justify-content: center;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

</div>

{{-- ── Recent Orders Table ───────────────────────────────────── --}}
<div class="section-card">
    <div class="section-header">
        <h2 class="section-title">Recent Orders</h2>
        <a href="#" class="view-all-link" id="link-view-all-orders">View All</a>
    </div>

    @if($pesananTerbaru->isEmpty())
        <div class="empty-state">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 001.95-1.57L23 6H6"/></svg>
            <p>Belum ada pesanan masuk.</p>
        </div>
    @else
    <table class="data-table" id="tbl-recent-orders">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesananTerbaru as $pesanan)
            <tr>
                <td><span class="order-id">#{{ $pesanan->id_pesanan }}</span></td>
                <td><span class="customer-name">{{ $pesanan->pelanggan?->nama_lengkap ?? '-' }}</span></td>
                <td>{{ $pesanan->tgl_pesanan->format('M d, Y') }}</td>
                <td>{{ $pesanan->grand_total_format }}</td>
                <td>
                    @php
                        $colorMap = [
                            'Menunggu Pembayaran' => 'warning',
                            'Diproses'            => 'info',
                            'Dikirim'             => 'primary',
                            'Selesai'             => 'success',
                            'Dibatalkan'          => 'danger',
                        ];
                        $color = $colorMap[$pesanan->status_pesanan] ?? 'info';
                        $labelMap = [
                            'Menunggu Pembayaran' => 'Pending',
                            'Diproses'            => 'Processing',
                            'Dikirim'             => 'Shipped',
                            'Selesai'             => 'Completed',
                            'Dibatalkan'          => 'Cancelled',
                        ];
                    @endphp
                    <span class="status-badge status-{{ $color }}">
                        {{ $labelMap[$pesanan->status_pesanan] ?? $pesanan->status_pesanan }}
                    </span>
                </td>
                <td>
                    <button class="action-btn" title="Lihat Detail" data-id="{{ $pesanan->id_pesanan }}">⋮</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Simple animation on table rows
    document.querySelectorAll('#tbl-recent-orders tbody tr').forEach((row, i) => {
        row.style.animationDelay = `${i * 0.04}s`;
        row.style.animation = 'fadeInUp .3s ease both';
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const revData = @json($revenueChart);
    
    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: revData.map(d => d.label),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revData.map(d => d.value),
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22, 163, 74, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#16a34a'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            if(value >= 1000000) return 'Rp ' + (value/1000000) + 'M';
                            return 'Rp ' + (value/1000) + 'k';
                        }
                    }
                }
            }
        }
    });

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusData = @json($statusDistribusi);
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: [
                    '#f59e0b', // Menunggu Ongkir/Pembayaran
                    '#3b82f6', // Diproses
                    '#8b5cf6', // Dikirim
                    '#16a34a', // Selesai
                    '#ef4444'  // Dibatalkan
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
            },
            cutout: '70%'
        }
    });
</script>
@endpush
