@extends('layouts.app')

@section('title', 'Manajemen Pesanan')
@section('breadcrumb-parent', 'Transaksi')
@section('breadcrumb', 'Pesanan')

@push('styles')
<style>
    /* ── Status badge pesanan ── */
    .status-menunggu  { background: var(--amber-100); color: #92400e; }
    .status-diproses  { background: var(--blue-100);  color: #1e40af; }
    .status-dikirim   { background: var(--purple-100);color: #5b21b6; }
    .status-selesai   { background: var(--green-100); color: #166534; }
    .status-dibatalkan{ background: var(--red-100);   color: #991b1b; }

    /* ── Modal overlay ── */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.4);
        z-index: 200;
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

    /* ── Payment status ── */
    .payment-unpaid { color: var(--orange-500); }
    .payment-paid   { color: var(--green-700); }
</style>
@endpush

@section('content')

{{-- ── Page Header ─────────────────────────────────────────────────────── --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Pesanan</h1>
        <p class="page-subtitle">Pantau dan kelola seluruh pesanan furnitur pelanggan.</p>
    </div>
    <a href="{{ route('admin.pesanan.export') }}" class="btn-secondary" id="btn-export-csv">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export CSV
    </a>
</div>

{{-- ── Filter & Pencarian ───────────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:1rem">
    <div style="padding:.85rem 1.25rem">
        <form method="GET" action="{{ route('admin.pesanan.index') }}" class="filter-bar" id="form-filter-pesanan">

            {{-- Pencarian ID atau nama pelanggan --}}
            <div class="search-input-wrap" style="flex:1">
                <span class="search-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Cari ID pesanan atau nama pelanggan..."
                    value="{{ $filterSearch }}"
                    id="input-search-pesanan"
                    style="min-width:0"
                >
            </div>

            {{-- Filter Status --}}
            <select name="status" class="filter-select" onchange="this.form.submit()" aria-label="Filter status pesanan">
                <option value="">Semua Status</option>
                @foreach ($statusPesanan as $st)
                    <option value="{{ $st }}" {{ $filterStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            {{-- Filter Periode --}}
            <select name="periode" class="filter-select" onchange="this.form.submit()" aria-label="Filter periode waktu">
                <option value="7"   {{ $filterPeriode === '7'   ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="30"  {{ $filterPeriode === '30'  ? 'selected' : '' }}>30 Hari Terakhir</option>
                <option value="90"  {{ $filterPeriode === '90'  ? 'selected' : '' }}>90 Hari Terakhir</option>
                <option value="all" {{ $filterPeriode === 'all' ? 'selected' : '' }}>Semua Waktu</option>
            </select>

            <button type="submit" class="btn-primary" style="padding:.5rem .9rem">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Cari
            </button>
        </form>
    </div>
</div>

{{-- ── Tabel Pesanan ────────────────────────────────────────────────────── --}}
<div class="card">
    <table class="data-table" id="tbl-pesanan">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Grand Total</th>
                <th>Status Pesanan</th>
                <th>Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesanan as $p)
            <tr>
                {{-- ID Pesanan --}}
                <td>
                    <span style="font-family:monospace;font-weight:600;font-size:.8rem;color:var(--text-h)">
                        {{ $p->id_pesanan }}
                    </span>
                </td>

                {{-- Nama Pelanggan --}}
                <td>
                    <span style="font-weight:500">{{ $p->pelanggan?->nama_lengkap ?? 'Pelanggan #' . $p->id_pelanggan }}</span>
                </td>

                {{-- Tanggal --}}
                <td style="color:var(--text-sub);white-space:nowrap">
                    {{ $p->tgl_pesanan->format('d M Y') }}
                    <div style="font-size:.72rem;color:var(--text-muted)">{{ $p->tgl_pesanan->format('H:i') }}</div>
                </td>

                {{-- Grand Total --}}
                <td style="font-weight:600">
                    Rp {{ number_format($p->grand_total, 0, ',', '.') }}
                </td>

                {{-- Status Pesanan (badge berwarna) --}}
                <td>
                    @php
                        $kelas = match($p->status_pesanan) {
                            'Menunggu Pembayaran' => 'status-menunggu',
                            'Diproses'           => 'status-diproses',
                            'Dikirim'            => 'status-dikirim',
                            'Selesai'            => 'status-selesai',
                            'Dibatalkan'         => 'status-dibatalkan',
                            default              => 'badge-secondary',
                        };
                    @endphp
                    <span class="badge {{ $kelas }}">{{ $p->status_pesanan }}</span>
                </td>

                {{-- Status Pembayaran --}}
                <td>
                    @if ($p->status_pembayaran === 'Lunas')
                        <span class="payment-paid" style="display:inline-flex;align-items:center;gap:.3rem;font-size:.845rem;font-weight:500">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Lunas
                        </span>
                    @else
                        <span class="payment-unpaid" style="display:inline-flex;align-items:center;gap:.3rem;font-size:.845rem;font-weight:500">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            {{ $p->status_pembayaran }}
                        </span>
                    @endif
                </td>

                {{-- Aksi --}}
                <td>
                    <div style="display:flex;gap:.4rem;align-items:center">
                        {{-- Lihat detail --}}
                        <a href="{{ route('admin.pesanan.show', $p->id_pesanan) }}" class="action-icon-btn" title="Lihat detail" aria-label="Detail pesanan {{ $p->id_pesanan }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>

                        {{-- Update status --}}
                        <button
                            class="action-icon-btn"
                            title="Ubah status"
                            onclick="bukaModalStatus('{{ $p->id_pesanan }}', '{{ $p->status_pesanan }}')"
                            aria-label="Ubah status pesanan {{ $p->id_pesanan }}"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 014-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 01-4 4H3"/></svg>
                        </button>

                        {{-- Konfirmasi pembayaran (hanya jika belum lunas) --}}
                        @if ($p->status_pembayaran !== 'Lunas')
                        <form
                            method="POST"
                            action="{{ route('admin.pesanan.konfirmasiPembayaran', $p->id_pesanan) }}"
                            onsubmit="return confirm('Konfirmasi pembayaran pesanan {{ $p->id_pesanan }} sudah Lunas?')"
                        >
                            @csrf @method('PATCH')
                            <button type="submit" class="action-icon-btn" title="Konfirmasi pembayaran" style="color:var(--green-700)" aria-label="Konfirmasi pembayaran {{ $p->id_pesanan }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 001.95-1.57L23 6H6"/></svg>
                        <h3>Belum ada pesanan</h3>
                        <p>Pesanan dari pelanggan akan muncul di sini.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if ($pesanan->hasPages())
    <div class="pagination-wrap">
        <span>Menampilkan {{ $pesanan->firstItem() }}–{{ $pesanan->lastItem() }} dari {{ $pesanan->total() }} pesanan</span>
        <div class="pagination">
            @if ($pesanan->onFirstPage())
                <span class="page-btn disabled">‹</span>
            @else
                <a href="{{ $pesanan->previousPageUrl() }}" class="page-btn">‹</a>
            @endif

            @foreach ($pesanan->getUrlRange(max(1,$pesanan->currentPage()-2), min($pesanan->lastPage(),$pesanan->currentPage()+2)) as $page => $url)
                @if ($page == $pesanan->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                @endif
            @endforeach

            @if ($pesanan->hasMorePages())
                <a href="{{ $pesanan->nextPageUrl() }}" class="page-btn">›</a>
            @else
                <span class="page-btn disabled">›</span>
            @endif
        </div>
    </div>
    @endif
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
                        @foreach ($statusPesanan as $st)
                            <option value="{{ $st }}">{{ $st }}</option>
                        @endforeach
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

@endsection

@push('scripts')
<script>
    function bukaModalStatus(idPesanan, statusSaat) {
        document.getElementById('modal-id-pesanan').textContent = idPesanan;
        document.getElementById('modal-status').value          = statusSaat;
        document.getElementById('form-update-status').action   = `/admin/pesanan/${idPesanan}/status`;
        document.getElementById('modal-overlay').classList.add('open');
    }

    function tutupModal() {
        document.getElementById('modal-overlay').classList.remove('open');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') tutupModal();
    });
</script>
@endpush
