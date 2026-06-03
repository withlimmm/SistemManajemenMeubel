@extends('layouts.app')

@section('title', 'Kategori Produk')
@section('breadcrumb-parent', 'Manajemen')
@section('breadcrumb', 'Kategori')

@push('styles')
<style>
    .kategori-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 1.25rem;
        align-items: start;
    }

    /* Form panel kanan */
    .form-panel {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: calc(var(--topbar-h) + 1.5rem);
    }
    .form-panel-title {
        font-size: .9rem;
        font-weight: 700;
        color: var(--text-h);
        margin-bottom: 1rem;
        padding-bottom: .75rem;
        border-bottom: 1px solid var(--border);
    }

    .kategori-slug {
        font-size: .75rem;
        color: var(--text-muted);
        font-family: monospace;
    }

    .action-icon-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: .3rem;
        border-radius: var(--radius-sm);
        transition: var(--ease);
        color: var(--text-muted);
        display: inline-flex;
    }
    .action-icon-btn:hover { background: var(--bg-page); color: var(--text-h); }
    .action-icon-btn.danger:hover { background: var(--red-100); color: var(--red-600); }
</style>
@endpush

@section('content')

{{-- ── Page Header ─────────────────────────────────────────────────────── --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Kategori Produk</h1>
        <p class="page-subtitle">Kelola kategori mebel yang tersedia di UD. Barokah.</p>
    </div>
</div>

<div class="kategori-grid">

    {{-- ── Tabel Kategori ──────────────────────────────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Semua Kategori ({{ $kategori->total() }})</span>
        </div>

        <table class="data-table" id="tbl-kategori">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Total Produk Aktif</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $index => $item)
                <tr>
                    <td style="color:var(--text-muted);width:40px">
                        {{ $kategori->firstItem() + $index }}
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--text-h)">{{ $item->nama_kategori }}</div>
                        <div class="kategori-slug">{{ $item->slug }}</div>
                    </td>
                    <td>
                        <span style="font-weight:600">{{ number_format($item->total_produk_aktif) }}</span>
                        <span style="color:var(--text-muted)"> produk</span>
                    </td>
                    <td>
                        @if ($item->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem;align-items:center">
                            {{-- Tombol Edit: isi form panel dengan data kategori --}}
                            <button
                                class="action-icon-btn"
                                title="Edit"
                                onclick="editKategori({{ $item->id_kategori }}, '{{ addslashes($item->nama_kategori) }}', '{{ addslashes($item->deskripsi ?? '') }}', {{ $item->is_active ? 1 : 0 }})"
                                aria-label="Edit kategori {{ $item->nama_kategori }}"
                            >
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </button>

                            {{-- Tombol Hapus --}}
                            <form
                                method="POST"
                                action="{{ route('admin.kategori.destroy', $item->id_kategori) }}"
                                onsubmit="return confirm('Hapus kategori \"{{ $item->nama_kategori }}\"? Pastikan tidak ada produk aktif di dalamnya.')"
                            >
                                @csrf @method('DELETE')
                                <button type="submit" class="action-icon-btn danger" title="Hapus" aria-label="Hapus kategori {{ $item->nama_kategori }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/></svg>
                            <h3>Belum ada kategori</h3>
                            <p>Tambahkan kategori pertama menggunakan form di sebelah kanan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if ($kategori->hasPages())
        <div class="pagination-wrap">
            <span>Menampilkan {{ $kategori->firstItem() }}–{{ $kategori->lastItem() }} dari {{ $kategori->total() }} kategori</span>
            <div class="pagination">
                @if ($kategori->onFirstPage())
                    <span class="page-btn disabled">‹</span>
                @else
                    <a href="{{ $kategori->previousPageUrl() }}" class="page-btn">‹</a>
                @endif

                @foreach ($kategori->getUrlRange(1, $kategori->lastPage()) as $page => $url)
                    @if ($page == $kategori->currentPage())
                        <span class="page-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($kategori->hasMorePages())
                    <a href="{{ $kategori->nextPageUrl() }}" class="page-btn">›</a>
                @else
                    <span class="page-btn disabled">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- ── Form Panel (Tambah / Edit) ─────────────────────────────────── --}}
    <div class="form-panel">
        <h2 class="form-panel-title" id="form-panel-title">Tambah Kategori Baru</h2>

        <form method="POST" id="form-kategori" action="{{ route('admin.kategori.store') }}">
            @csrf
            {{-- Field _method akan diubah ke PUT saat mode edit --}}
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="id_kategori_edit" id="id-kategori-edit" value="">

            {{-- Nama Kategori --}}
            <div class="form-group">
                <label class="form-label" for="nama_kategori">
                    Nama Kategori <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="nama_kategori"
                    name="nama_kategori"
                    class="form-control {{ $errors->has('nama_kategori') ? 'is-invalid' : '' }}"
                    placeholder="Contoh: Meja, Kursi, Lemari..."
                    value="{{ old('nama_kategori') }}"
                    required
                >
                @error('nama_kategori')
                    <div class="invalid-msg">{{ $message }}</div>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    class="form-control"
                    rows="3"
                    placeholder="Deskripsi singkat kategori ini..."
                >{{ old('deskripsi') }}</textarea>
            </div>

            {{-- Status (hanya tampil saat mode edit) --}}
            <div class="form-group" id="status-group" style="display:none">
                <label class="form-label">Status</label>
                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.845rem">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                        style="width:15px;height:15px;accent-color:var(--green-700)">
                    Aktif (tampil di katalog)
                </label>
            </div>

            {{-- Tombol Aksi --}}
            <div style="display:flex;gap:.6rem;margin-top:1.25rem">
                <button type="submit" class="btn-primary" style="flex:1">
                    <span id="btn-submit-icon">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </span>
                    <span id="btn-submit-label">Tambah Kategori</span>
                </button>
                <button type="button" class="btn-secondary" onclick="resetForm()" id="btn-reset" style="display:none">
                    Batal
                </button>
            </div>
        </form>
    </div>

</div>

@endsection

@push('scripts')
<script>
    /**
     * Set form ke mode EDIT dengan data kategori yang dipilih.
     * Diinvoke dari tombol edit pada setiap baris tabel.
     */
    function editKategori(id, nama, deskripsi, isActive) {
        const form = document.getElementById('form-kategori');

        // Ubah action & method ke mode update
        form.action = `/admin/kategori/${id}`;
        document.getElementById('form-method').value = 'PUT';

        // Isi field dengan data yang ada
        document.getElementById('nama_kategori').value = nama;
        document.getElementById('deskripsi').value     = deskripsi;
        document.getElementById('is_active').checked  = Boolean(isActive);

        // Tampilkan field status & tombol batal
        document.getElementById('status-group').style.display = 'block';
        document.getElementById('btn-reset').style.display    = '';

        // Update UI panel
        document.getElementById('form-panel-title').textContent = 'Edit Kategori';
        document.getElementById('btn-submit-label').textContent = 'Simpan Perubahan';
        document.getElementById('btn-submit-icon').innerHTML    =
            `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`;

        // Scroll ke form panel
        document.querySelector('.form-panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /**
     * Reset form ke mode TAMBAH.
     */
    function resetForm() {
        const form = document.getElementById('form-kategori');

        form.action = "{{ route('admin.kategori.store') }}";
        form.reset();

        document.getElementById('form-method').value          = 'POST';
        document.getElementById('status-group').style.display = 'none';
        document.getElementById('btn-reset').style.display    = 'none';
        document.getElementById('form-panel-title').textContent = 'Tambah Kategori Baru';
        document.getElementById('btn-submit-label').textContent = 'Tambah Kategori';
        document.getElementById('btn-submit-icon').innerHTML    =
            `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>`;
    }

    // Jika ada error validasi, form langsung terbuka sesuai data lama
    @if ($errors->any())
        document.getElementById('btn-reset').style.display = '';
    @endif
</script>
@endpush
