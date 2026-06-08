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
    .action-cell {
        position: relative;
    }
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-muted);
        padding: .3rem .5rem;
        border-radius: var(--radius-sm);
        transition: var(--transition);
        font-size: 1.2rem;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .action-btn:hover {
        background: var(--bg-page);
        color: var(--text-primary);
    }
    .action-btn.active {
        background: var(--bg-page);
        color: var(--text-primary);
    }

    /* Dropdown — pakai position:fixed agar tidak terpotong overflow parent */
    .action-dropdown {
        display: none;
        position: fixed;
        background: var(--bg-card, #fff);
        border: 1px solid var(--border, #e5e7eb);
        border-radius: 10px;
        box-shadow: 0 8px 28px rgba(0,0,0,.14), 0 2px 8px rgba(0,0,0,.08);
        min-width: 180px;
        z-index: 9999;
        overflow: hidden;
    }
    .action-dropdown.show { display: block; animation: dropdownFade .15s ease; }
    @keyframes dropdownFade {
        from { opacity: 0; transform: translateY(-6px) scale(.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: .6rem;
        padding: .65rem 1rem;
        font-size: .845rem;
        color: var(--text-primary, #111827);
        text-decoration: none;
        background: none;
        border: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: background .12s;
        white-space: nowrap;
    }
    .dropdown-item:hover { background: var(--bg-page, #f9fafb); }
    .dropdown-item svg { flex-shrink: 0; opacity: .75; }
    .dropdown-item.danger { color: #ef4444; }
    .dropdown-item.danger:hover { background: #fef2f2; }
    .dropdown-divider {
        height: 1px;
        background: var(--border, #e5e7eb);
        margin: .2rem 0;
    }

    /* Global order-menu animation */
    #order-menu { animation: omFadeIn .14s ease; }
    @keyframes omFadeIn {
        from { opacity: 0; transform: translateY(-5px) scale(.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        color: var(--text-muted);
    }
    .empty-state svg { margin-bottom: .75rem; opacity: .5; }
    .empty-state p { font-size: .875rem; }

    /* ── Modal overlay ── */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.4);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity .2s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }

    .modal {
        background: white;
        border-radius: var(--radius-lg);
        width: 100%;
        max-width: 400px;
        box-shadow: var(--shadow-lg);
        transform: scale(.96);
        transition: transform .2s;
    }
    .modal-overlay.open .modal { transform: scale(1); }

    .modal-header {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modal-title { font-size: .9rem; font-weight: 700; color: var(--text-h); }
    .modal-close {
        background: none; border: none; cursor: pointer;
        color: var(--text-muted); padding: .3rem; border-radius: var(--radius-sm);
        transition: var(--ease); display: flex;
    }
    .modal-close:hover { background: var(--bg-page); }
    .modal-body { padding: 1.25rem; }
    .modal-footer {
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex; gap: .6rem; justify-content: flex-end;
    }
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
        <a href="{{ route('admin.pesanan.index') }}" class="view-all-link" id="link-view-all-orders">View All</a>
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
                <td class="action-cell" style="width:48px;text-align:center">
                    <button
                        class="action-btn"
                        title="Aksi"
                        data-id="{{ $pesanan->id_pesanan }}"
                        data-status="{{ $pesanan->status_pesanan }}"
                        data-show-url="{{ route('admin.pesanan.show', $pesanan->id_pesanan) }}"
                        data-cancel-url="{{ route('admin.pesanan.updateStatus', $pesanan->id_pesanan) }}"
                        data-csrf="{{ csrf_token() }}"
                        onclick="openOrderMenu(event, this)"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >⋮</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection

{{-- ── Global Order Action Dropdown (dipasang langsung di body via JS) ── --}}
<div id="order-menu" role="menu" aria-label="Aksi Pesanan" style="
    display:none;
    position:fixed;
    z-index:99999;
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:10px;
    box-shadow:0 8px 28px rgba(0,0,0,.15),0 2px 8px rgba(0,0,0,.08);
    min-width:190px;
    overflow:hidden;
    font-family:'Inter',sans-serif;
">
    <a id="om-lihat" href="#" class="dropdown-item" role="menuitem">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Lihat Detail
    </a>
    <button id="om-update" class="dropdown-item" role="menuitem">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        Update Status
    </button>
    <div style="height:1px;background:#e5e7eb;margin:.2rem 0"></div>
    <button id="om-batalkan" class="dropdown-item danger" role="menuitem">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        Batalkan Pesanan
    </button>
</div>

{{-- ════════════════════════════════════════════════════════════════════════
     MODAL — Ubah Status Pesanan
     ════════════════════════════════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-overlay" onclick="tutupModal()">
    <div class="modal" onclick="event.stopPropagation()" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-header">
            <h2 class="modal-title" id="modal-title">Ubah Status Pesanan</h2>
            <button class="modal-close" onclick="tutupModal()" aria-label="Tutup modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" id="form-update-status">
            @csrf @method('PATCH')
            <div class="modal-body">
                <p style="font-size:.845rem;color:var(--text-sub);margin-bottom:1rem">
                    Pesanan: <strong id="modal-id-pesanan" style="color:var(--text-h)"></strong>
                </p>
                <div class="form-group" style="margin:0">
                    <label class="form-label" for="modal-status">Status Baru <span class="required">*</span></label>
                    <select id="modal-status" name="status_pesanan" class="form-control" required>
                        <option value="Menunggu Ongkir">Menunggu Ongkir</option>
                        <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Dikirim">Dikirim</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Dibatalkan">Dibatalkan</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="tutupModal()">Batal</button>
                <button type="submit" class="btn-primary">Simpan Status</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Simple animation on table rows
    document.querySelectorAll('#tbl-recent-orders tbody tr').forEach((row, i) => {
        row.style.animationDelay = `${i * 0.04}s`;
        row.style.animation = 'fadeInUp .3s ease both';
    });

    // ── Global Order Action Dropdown ────────────────────
    const orderMenu  = document.getElementById('order-menu');
    let   activeBtn  = null;

    // Pastikan order-menu ada di body (bukan di dalam container manapun)
    document.body.appendChild(orderMenu);

    function openOrderMenu(e, btn) {
        e.stopPropagation();

        // Toggle: tutup jika sudah terbuka untuk tombol yang sama
        if (activeBtn === btn && orderMenu.style.display !== 'none') {
            closeOrderMenu();
            return;
        }

        // Isi data dari data-* attributes
        const id        = btn.dataset.id;
        const status    = btn.dataset.status;
        const showUrl   = btn.dataset.showUrl;
        const cancelUrl = btn.dataset.cancelUrl;
        const csrf      = btn.dataset.csrf;

        // Lihat Detail
        document.getElementById('om-lihat').href   = showUrl;
        
        // Update Status (buka modal)
        document.getElementById('om-update').onclick = function(event) {
            event.preventDefault();
            closeOrderMenu();
            bukaModalStatus(id, status, cancelUrl);
        };

        // Batalkan Pesanan
        const batalkanBtn = document.getElementById('om-batalkan');
        const canCancel   = !['Selesai', 'Dibatalkan'].includes(status);
        batalkanBtn.disabled       = !canCancel;
        batalkanBtn.style.opacity  = canCancel ? '1' : '0.4';
        batalkanBtn.style.cursor   = canCancel ? 'pointer' : 'not-allowed';
        batalkanBtn.onclick = canCancel ? function() {
            if (!confirm('Batalkan pesanan #' + id + '?')) return;
            const form = document.createElement('form');
            form.method  = 'POST';
            form.action  = cancelUrl;
            form.innerHTML = `<input name="_token" value="${csrf}">
                              <input name="_method" value="PATCH">
                              <input name="status_pesanan" value="Dibatalkan">`;
            document.body.appendChild(form);
            form.submit();
        } : null;

        // Tampilkan sementara tak terlihat untuk ukur dimensi
        orderMenu.style.visibility = 'hidden';
        orderMenu.style.display    = 'block';

        const btnRect = btn.getBoundingClientRect();
        const mw = orderMenu.offsetWidth;
        const mh = orderMenu.offsetHeight;
        const vw = window.innerWidth;
        const vh = window.innerHeight;

        // Default: bawah tombol, rata kanan
        let top  = btnRect.bottom + 6;
        let left = btnRect.right  - mw;

        // Cegah keluar tepi kiri
        if (left < 8) left = 8;
        // Cegah keluar tepi kanan
        if (left + mw > vw - 8) left = vw - mw - 8;
        // Jika kurang ruang di bawah, tampilkan di atas tombol
        if (top + mh > vh - 8) top = btnRect.top - mh - 6;
        // Pastikan tidak di atas layar
        if (top < 8) top = 8;

        orderMenu.style.top        = top  + 'px';
        orderMenu.style.left       = left + 'px';
        orderMenu.style.visibility = 'visible';

        activeBtn = btn;
        btn.classList.add('active');
        btn.setAttribute('aria-expanded', 'true');
    }

    function closeOrderMenu() {
        orderMenu.style.display = 'none';
        if (activeBtn) {
            activeBtn.classList.remove('active');
            activeBtn.setAttribute('aria-expanded', 'false');
            activeBtn = null;
        }
    }

    // Tutup saat klik di luar dropdown
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#order-menu') && !e.target.closest('.action-btn')) {
            closeOrderMenu();
        }
    });

    // Tutup & reposisi saat scroll
    window.addEventListener('scroll', closeOrderMenu, true);

    // Tutup saat Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeOrderMenu();
            tutupModal();
        }
    });

    // ── Modal Update Status ─────────────────────────────
    function bukaModalStatus(idPesanan, statusSaat, updateUrl) {
        document.getElementById('modal-id-pesanan').textContent = '#' + idPesanan;
        document.getElementById('modal-status').value          = statusSaat;
        document.getElementById('form-update-status').action   = updateUrl;
        document.getElementById('modal-overlay').classList.add('open');
    }

    function tutupModal() {
        document.getElementById('modal-overlay').classList.remove('open');
    }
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
