@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('breadcrumb-parent', 'Manajemen')
@section('breadcrumb', 'Produk')

{{-- Search bar di tengah topbar --}}
@section('topbar-center')
<form method="GET" action="{{ route('admin.produk.index') }}" id="form-search-topbar">
    @foreach (request()->except('search', 'page') as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
    @endforeach
    <div class="topbar-search">
        <span class="topbar-search-icon">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
        <input
            type="text"
            name="search"
            class="topbar-search-input"
            placeholder="Cari nama atau kode produk..."
            value="{{ request('search') }}"
            id="topbar-search-input"
        >
    </div>
</form>
@endsection

@push('styles')
<style>
    /* ── Stat Cards ── */
    .stat-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: .9rem;
        box-shadow: var(--shadow-sm);
    }
    .stat-icon-wrap {
        width: 42px; height: 42px;
        border-radius: var(--radius);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-label { font-size: .72rem; font-weight: 500; text-transform: uppercase; letter-spacing: .06em; color: var(--text-muted); }
    .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--text-h); letter-spacing: -.03em; line-height: 1.1; }

    /* ── Filter Bar ── */
    .filter-section {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        padding: .85rem 1.25rem;
        border-bottom: none;
    }

    /* ── Slide Panel (Tambah/Edit Produk) ── */
    .panel-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.35);
        z-index: 200;
        opacity: 0;
        pointer-events: none;
        transition: opacity .25s ease;
    }
    .panel-overlay.open { opacity: 1; pointer-events: all; }

    .slide-panel {
        position: fixed;
        top: 0; right: 0;
        width: 420px;
        height: 100vh;
        background: white;
        z-index: 201;
        box-shadow: -8px 0 32px rgba(0,0,0,.12);
        transform: translateX(100%);
        transition: transform .3s cubic-bezier(.16,1,.3,1);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .slide-panel.open { transform: translateX(0); }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        flex-shrink: 0;
    }
    .panel-title { font-size: 1rem; font-weight: 700; color: var(--text-h); }
    .panel-close {
        background: none; border: none; cursor: pointer;
        color: var(--text-muted); padding: .3rem; border-radius: var(--radius-sm);
        transition: var(--ease); display: flex;
    }
    .panel-close:hover { background: var(--bg-page); color: var(--text-h); }

    .panel-body {
        flex: 1;
        overflow-y: auto;
        padding: 1.25rem 1.5rem;
    }

    .panel-footer {
        display: flex;
        gap: .6rem;
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        flex-shrink: 0;
    }

    /* ── Upload Gambar ── */
    .upload-zone {
        border: 2px dashed var(--border-dark);
        border-radius: var(--radius);
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: var(--ease);
        position: relative;
        background: var(--bg-page);
        min-height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .5rem;
    }
    .upload-zone:hover, .upload-zone.drag-over {
        border-color: var(--green-600);
        background: var(--green-100);
    }
    .upload-zone input[type="file"] {
        position: absolute; inset: 0;
        opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .upload-zone-icon { color: var(--text-muted); }
    .upload-zone-text { font-size: .82rem; color: var(--text-sub); font-weight: 500; }
    .upload-zone-hint { font-size: .72rem; color: var(--text-muted); }
    .upload-preview {
        width: 100%; max-height: 160px;
        object-fit: contain; border-radius: var(--radius-sm);
        display: none;
    }

    /* ── Stok badge ── */
    .stok-rendah { color: var(--orange-500); font-weight: 700; }

    /* ── Foto produk thumbnail ── */
    .produk-thumb {
        width: 42px; height: 42px;
        border-radius: var(--radius-sm);
        object-fit: cover;
        background: var(--bg-page);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted); flex-shrink: 0;
    }
    .produk-thumb img { width: 100%; height: 100%; object-fit: cover; border-radius: inherit; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
</style>
@endpush

@section('content')

{{-- ── Stat Cards ──────────────────────────────────────────────────────── --}}
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:#f0fdf4">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        </div>
        <div>
            <div class="stat-label">Total Produk</div>
            <div class="stat-value">{{ number_format($statTotalProduk) }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:#fff7ed">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div>
            <div class="stat-label">Stok Menipis (≤ 5)</div>
            <div class="stat-value" style="{{ $statStokMenipis > 0 ? 'color:var(--orange-500)' : '' }}">
                {{ number_format($statStokMenipis) }}
            </div>
        </div>
    </div>
</div>

{{-- ── Filter + Tabel Produk ───────────────────────────────────────────── --}}
<div class="filter-section">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
        <form method="GET" action="{{ route('admin.produk.index') }}" class="filter-bar" id="form-filter">
            {{-- Filter: Kategori --}}
            <select name="id_kategori" class="filter-select" onchange="this.form.submit()" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach ($daftarKategori as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            {{-- Filter: Jenis Kayu --}}
            <select name="kualitas_kayu" class="filter-select" onchange="this.form.submit()" aria-label="Filter jenis kayu">
                <option value="">Semua Kayu</option>
                @foreach ($daftarKayu as $kayu)
                    <option value="{{ $kayu }}" {{ request('kualitas_kayu') == $kayu ? 'selected' : '' }}>
                        {{ $kayu }}
                    </option>
                @endforeach
            </select>

            {{-- Reset filter jika aktif --}}
            @if (request()->hasAny(['id_kategori', 'kualitas_kayu', 'search']))
                <a href="{{ route('admin.produk.index') }}" class="btn-secondary" style="padding:.5rem .85rem">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Reset
                </a>
            @endif
        </form>

        {{-- Tombol Tambah Produk --}}
        <button class="btn-primary" id="btn-buka-panel" onclick="resetPanel(); bukaPanel()" aria-label="Tambah produk baru">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Produk
        </button>
    </div>
</div>

{{-- Tabel --}}
<div class="card" style="border-radius:0 0 var(--radius-lg) var(--radius-lg)">
    <table class="data-table" id="tbl-produk">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Jenis Kayu</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produk as $item)
            <tr>
                {{-- Foto --}}
                <td style="width:60px">
                    <div class="produk-thumb">
                        @if ($item->gambar_produk)
                            <img src="{{ asset('storage/' . $item->gambar_produk) }}" alt="{{ $item->nama_produk }}">
                        @else
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        @endif
                    </div>
                </td>

                {{-- Nama + SKU --}}
                <td>
                    <div style="font-weight:600;color:var(--text-h)">{{ $item->nama_produk }}</div>
                    <div style="font-size:.72rem;color:var(--text-muted);font-family:monospace">SKU: {{ $item->kode_produk }}</div>
                </td>

                {{-- Kategori --}}
                <td>
                    <span class="badge badge-secondary">{{ $item->kategori?->nama_kategori ?? '-' }}</span>
                </td>

                {{-- Jenis Kayu --}}
                <td style="color:var(--text-sub)">{{ $item->kualitas_kayu }}</td>

                {{-- Harga --}}
                <td style="font-weight:600">{{ number_format($item->harga, 0, ',', '.') }}</td>

                {{-- Stok --}}
                <td>
                    @if ($item->stok <= 5)
                        <span class="badge badge-danger stok-rendah">{{ $item->stok }}</span>
                    @else
                        <span style="font-weight:600">{{ $item->stok }}</span>
                    @endif
                </td>

                {{-- Aksi --}}
                <td>
                    <div style="display:flex;gap:.4rem">
                        {{-- Edit --}}
                        <button
                            class="action-icon-btn"
                            title="Edit produk"
                            onclick="editProduk({{ $item->id_produk }}, {{ json_encode($item) }})"
                            aria-label="Edit {{ $item->nama_produk }}"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </button>

                        {{-- Nonaktifkan --}}
                        <form
                            method="POST"
                            action="{{ route('admin.produk.destroy', $item->id_produk) }}"
                            onsubmit="return confirm('Nonaktifkan produk \"{{ $item->nama_produk }}\"? Produk tidak akan muncul di katalog.')"
                        >
                            @csrf @method('DELETE')
                            <button type="submit" class="action-icon-btn danger" title="Nonaktifkan" aria-label="Nonaktifkan {{ $item->nama_produk }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
                        <h3>Belum ada produk</h3>
                        <p>Klik "+ Tambah Produk" untuk menambahkan produk pertama.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if ($produk->hasPages())
    <div class="pagination-wrap">
        <span>Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }} dari {{ $produk->total() }} produk</span>
        <div class="pagination">
            @if ($produk->onFirstPage())
                <span class="page-btn disabled">‹</span>
            @else
                <a href="{{ $produk->previousPageUrl() }}" class="page-btn">‹</a>
            @endif

            @foreach ($produk->getUrlRange(max(1, $produk->currentPage()-2), min($produk->lastPage(), $produk->currentPage()+2)) as $page => $url)
                @if ($page == $produk->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                @endif
            @endforeach

            @if ($produk->hasMorePages())
                <a href="{{ $produk->nextPageUrl() }}" class="page-btn">›</a>
            @else
                <span class="page-btn disabled">›</span>
            @endif
        </div>
    </div>
    @endif
</div>

{{-- ════════════════════════════════════════════════════════════════════════
     SLIDE PANEL — Tambah / Edit Produk
     ════════════════════════════════════════════════════════════════════════ --}}
<div class="panel-overlay" id="panel-overlay" onclick="tutupPanel()"></div>

<div class="slide-panel" id="slide-panel" role="dialog" aria-modal="true" aria-labelledby="panel-title">

    <div class="panel-header">
        <h2 class="panel-title" id="panel-title">Tambah Produk Baru</h2>
        <button class="panel-close" onclick="tutupPanel()" aria-label="Tutup panel">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <div class="panel-body">
        <form method="POST" action="{{ route('admin.produk.store') }}" id="form-produk" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="produk-method" value="POST">
            <input type="hidden" name="id_produk" id="panel-id-produk" value="{{ old('id_produk') }}">

            {{-- Upload Foto --}}
            <div class="form-group">
                <label class="form-label">Foto Produk <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                <div class="upload-zone" id="upload-zone">
                    <input
                        type="file"
                        name="gambar_produk"
                        id="gambar_produk"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        onchange="previewGambar(this)"
                    >
                    <img src="" alt="Preview" class="upload-preview" id="gambar-preview"
                         style="display:none;width:100%;max-height:160px;object-fit:contain;border-radius:var(--radius-sm)">
                    <div id="upload-placeholder">
                        <svg class="upload-zone-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <div class="upload-zone-text">Pilih file atau seret &amp; lepas</div>
                        <div class="upload-zone-hint">PNG, JPG hingga 5 MB</div>
                    </div>
                    <div id="upload-filename" style="display:none;font-size:.78rem;color:var(--green-700);font-weight:500;margin-top:.25rem"></div>
                </div>
                @error('gambar_produk')
                    <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nama Produk --}}
            <div class="form-group">
                <label class="form-label" for="panel-nama-produk">
                    Nama Produk <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="panel-nama-produk"
                    name="nama_produk"
                    class="form-control"
                    placeholder="Masukkan nama mebel"
                    value="{{ old('nama_produk') }}"
                    required
                >
                @error('nama_produk')
                    <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kategori & Jenis Kayu --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="panel-id-kategori">
                        Kategori <span class="required">*</span>
                    </label>
                    <select id="panel-id-kategori" name="id_kategori" class="form-control" required>
                        <option value="">Pilih...</option>
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="panel-kualitas-kayu">
                        Jenis Kayu <span class="required">*</span>
                    </label>
                    <select id="panel-kualitas-kayu" name="kualitas_kayu" class="form-control" required>
                        <option value="">Pilih...</option>
                        @foreach ($daftarKayu as $kayu)
                            <option value="{{ $kayu }}" {{ old('kualitas_kayu') == $kayu ? 'selected' : '' }}>{{ $kayu }}</option>
                        @endforeach
                    </select>
                    @error('kualitas_kayu')
                        <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Harga & Stok --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="panel-harga">
                        Harga (Rp) <span class="required">*</span>
                    </label>
                    <input type="number" id="panel-harga" name="harga" class="form-control" placeholder="0" min="0" step="any" value="{{ old('harga') }}" required>
                    @error('harga')
                        <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="panel-stok">
                        Stok <span class="required">*</span>
                    </label>
                    <input type="number" id="panel-stok" name="stok" class="form-control" placeholder="0" min="0" value="{{ old('stok') }}" required>
                    @error('stok')
                        <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Dimensi & Berat --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="panel-dimensi">Dimensi</label>
                    <input type="text" id="panel-dimensi" name="dimensi" class="form-control" placeholder="Contoh: 120x60x75 cm" value="{{ old('dimensi') }}">
                    @error('dimensi')
                        <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="panel-berat">Berat (kg)</label>
                    <input type="number" id="panel-berat" name="berat_kg" class="form-control" placeholder="0.0" min="0" step="0.1" value="{{ old('berat_kg') }}">
                    @error('berat_kg')
                        <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label class="form-label" for="panel-deskripsi">Deskripsi <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                <textarea id="panel-deskripsi" name="deskripsi_produk" class="form-control" rows="3" placeholder="Detail finishing, dimensi, dll...">{{ old('deskripsi_produk') }}</textarea>
                @error('deskripsi_produk')
                    <div style="color:var(--orange-500);font-size:0.8rem;margin-top:0.25rem">{{ $message }}</div>
                @enderror
            </div>
        </form>
    </div>

    <div class="panel-footer">
        <button type="button" class="btn-secondary" onclick="tutupPanel()" style="flex:1">Batal</button>
        <button type="button" class="btn-primary" onclick="submitFormProduk()" style="flex:2" id="btn-simpan-produk">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Simpan
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ─── Panel Open/Close ─────────────────────────────────────────────────

    function bukaPanel(judul = 'Tambah Produk Baru') {
        document.getElementById('panel-overlay').classList.add('open');
        document.getElementById('slide-panel').classList.add('open');
        document.getElementById('panel-title').textContent = judul;
        document.body.style.overflow = 'hidden';
    }

    function tutupPanel() {
        document.getElementById('panel-overlay').classList.remove('open');
        document.getElementById('slide-panel').classList.remove('open');
        document.body.style.overflow = '';
    }

    // Tutup dengan Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') tutupPanel();
    });

    // ─── Mode Edit: isi panel dengan data produk ─────────────────────────

    function editProduk(id, data) {
        const form = document.getElementById('form-produk');

        // Reset form terlebih dahulu (bersihkan state sebelumnya)
        resetPanel(false);

        // Ubah action & method ke update
        form.action = `/admin/produk/${id}`;
        document.getElementById('produk-method').value = 'PUT';
        document.getElementById('panel-id-produk').value = id;

        // Isi field dengan data produk yang ada
        document.getElementById('panel-nama-produk').value   = data.nama_produk;
        document.getElementById('panel-id-kategori').value   = data.id_kategori;
        document.getElementById('panel-kualitas-kayu').value = data.kualitas_kayu;
        document.getElementById('panel-harga').value         = data.harga;
        document.getElementById('panel-stok').value          = data.stok;
        document.getElementById('panel-dimensi').value       = data.dimensi ?? '';
        document.getElementById('panel-berat').value         = data.berat_kg ?? '';
        document.getElementById('panel-deskripsi').value     = data.deskripsi_produk ?? '';

        // Tampilkan preview gambar jika ada, sembunyikan placeholder
        const preview     = document.getElementById('gambar-preview');
        const placeholder = document.getElementById('upload-placeholder');
        const filename    = document.getElementById('upload-filename');

        if (data.gambar_produk) {
            preview.src           = `/storage/${data.gambar_produk}`;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
            filename.style.display    = 'none';
        } else {
            preview.style.display     = 'none';
            preview.src               = '';
            placeholder.style.display = '';
            filename.style.display    = 'none';
            filename.textContent      = '';
        }

        bukaPanel('Edit Produk');
    }

    // ─── Reset panel ke mode Tambah ──────────────────────────────────────

    function resetPanel(reopenAsTambah = true) {
        const form = document.getElementById('form-produk');
        form.action = "{{ route('admin.produk.store') }}";
        document.getElementById('produk-method').value = 'POST';
        document.getElementById('panel-id-produk').value = '';

        // Reset semua field secara manual agar file input juga ikut bersih
        document.getElementById('panel-nama-produk').value   = '';
        document.getElementById('panel-id-kategori').value   = '';
        document.getElementById('panel-kualitas-kayu').value = '';
        document.getElementById('panel-harga').value         = '';
        document.getElementById('panel-stok').value          = '';
        document.getElementById('panel-dimensi').value       = '';
        document.getElementById('panel-berat').value         = '';
        document.getElementById('panel-deskripsi').value     = '';

        // Reset file input secara eksplisit
        const fileInput = document.getElementById('gambar_produk');
        fileInput.value = '';

        // Reset preview gambar
        const preview     = document.getElementById('gambar-preview');
        preview.src               = '';
        preview.style.display     = 'none';
        document.getElementById('upload-placeholder').style.display = '';
        document.getElementById('upload-filename').style.display    = 'none';
        document.getElementById('upload-filename').textContent      = '';
    }

    // Reset form ketika panel ditutup lewat overlay
    document.getElementById('panel-overlay').addEventListener('click', () => resetPanel());
    // Reset juga saat tombol Batal ditekan — override tutupPanel
    document.querySelector('.panel-footer .btn-secondary').addEventListener('click', () => resetPanel());

    // ─── Submit form ──────────────────────────────────────────────────────

    function submitFormProduk() {
        document.getElementById('form-produk').submit();
    }

    // ─── Preview gambar yang diunggah ─────────────────────────────────────

    function previewGambar(input) {
        if (input.files && input.files[0]) {
            const file   = input.files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview     = document.getElementById('gambar-preview');
                const placeholder = document.getElementById('upload-placeholder');
                const filename    = document.getElementById('upload-filename');

                preview.src           = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';

                // Tampilkan nama file sebagai konfirmasi
                filename.textContent  = '✓ ' + file.name;
                filename.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    // ─── Topbar search: submit saat Enter ─────────────────────────────────

    document.getElementById('topbar-search-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('form-search-topbar').submit();
        }
    });

    // ─── Tampilkan error jika ada validasi gagal ──────────────────────────
    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            // Kita buka panel karena ada error
            bukaPanel('Error Validasi');
            // Jika methodnya PUT (sedang edit), ubah form
            @if(old('_method') == 'PUT' && old('id_produk'))
                document.getElementById('produk-method').value = 'PUT';
                document.getElementById('form-produk').action = `/admin/produk/{{ old('id_produk') }}`;
            @endif
        });
    @endif
</script>
@endpush
