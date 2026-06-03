@extends('layouts.app')

@section('title', 'Request Custom')
@section('breadcrumb-parent', 'Transaksi')
@section('breadcrumb', 'Request Custom')

@push('styles')
<style>
    /* ════════════════════════════════════════════════════════════════════
     * KANBAN BOARD
     * ════════════════════════════════════════════════════════════════════ */
    .kanban-board {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        align-items: start;
        overflow-x: auto;
    }

    /* Kolom kanban */
    .kanban-column {
        background: var(--bg-page);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        overflow: hidden;
        min-width: 220px;
    }

    .kanban-column-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .85rem 1rem;
        border-bottom: 1px solid var(--border);
        background: white;
    }
    .kanban-column-title {
        font-size: .82rem;
        font-weight: 700;
        color: var(--text-h);
    }
    .kanban-count {
        min-width: 22px; height: 22px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .7rem;
        font-weight: 700;
    }

    /* Warna header per kolom */
    .col-menunggu  .kanban-column-header { border-top: 3px solid var(--amber-500); }
    .col-revisi    .kanban-column-header { border-top: 3px solid var(--blue-500); }
    .col-disetujui .kanban-column-header { border-top: 3px solid var(--green-600); }
    .col-ditolak   .kanban-column-header { border-top: 3px solid var(--red-500); }

    .col-menunggu  .kanban-count { background: var(--amber-100); color: #92400e; }
    .col-revisi    .kanban-count { background: var(--blue-100);  color: #1e40af; }
    .col-disetujui .kanban-count { background: var(--green-100); color: #166534; }
    .col-ditolak   .kanban-count { background: var(--red-100);   color: #991b1b; }

    .kanban-cards { padding: .6rem; display: flex; flex-direction: column; gap: .55rem; min-height: 80px; }

    /* Kartu request */
    .req-card {
        background: white;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: .9rem;
        box-shadow: var(--shadow-sm);
        transition: var(--ease);
        cursor: default;
    }
    .req-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-1px);
        border-color: var(--border-dark);
    }

    .req-card-top {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
        margin-bottom: .65rem;
    }
    .req-thumb {
        width: 44px; height: 44px;
        border-radius: var(--radius-sm);
        object-fit: cover;
        background: var(--bg-page);
        border: 1px solid var(--border);
        flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted);
        overflow: hidden;
    }
    .req-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .req-id {
        font-size: .68rem;
        font-weight: 600;
        color: var(--text-muted);
        font-family: monospace;
        letter-spacing: .04em;
    }
    .req-pelanggan {
        font-size: .845rem;
        font-weight: 700;
        color: var(--text-h);
        line-height: 1.2;
    }
    .req-deskripsi {
        font-size: .78rem;
        color: var(--text-sub);
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .req-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: .65rem;
        padding-top: .6rem;
        border-top: 1px solid var(--border);
    }
    .req-date {
        display: flex; align-items: center; gap: .3rem;
        font-size: .72rem; color: var(--text-muted);
    }

    /* Tombol Review pada kartu */
    .btn-review {
        padding: .28rem .65rem;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid;
        transition: var(--ease);
        white-space: nowrap;
    }
    .col-menunggu  .btn-review { color: #92400e; border-color: var(--amber-500); background: var(--amber-100); }
    .col-revisi    .btn-review { color: #1e40af; border-color: var(--blue-500);  background: var(--blue-100); }
    .col-disetujui .btn-review { color: #166534; border-color: var(--green-600); background: var(--green-100); }
    .col-ditolak   .btn-review { color: #991b1b; border-color: var(--red-500);   background: var(--red-100); }
    .btn-review:hover { opacity: .8; }

    /* Empty column state */
    .kanban-empty {
        text-align: center;
        padding: 2rem 1rem;
        color: var(--text-muted);
        font-size: .78rem;
    }

    /* Modal Update Status */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,.4);
        z-index: 200;
        display: flex; align-items: center; justify-content: center;
        opacity: 0; pointer-events: none; transition: opacity .2s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal {
        background: white; border-radius: var(--radius-lg);
        width: 100%; max-width: 420px;
        box-shadow: var(--shadow-lg);
        transform: scale(.96); transition: transform .2s;
    }
    .modal-overlay.open .modal { transform: scale(1); }
    .modal-header {
        padding: 1.1rem 1.25rem; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .modal-title { font-size: .9rem; font-weight: 700; color: var(--text-h); }
    .modal-close {
        background: none; border: none; cursor: pointer;
        color: var(--text-muted); padding: .3rem; border-radius: var(--radius-sm);
        transition: var(--ease); display: flex;
    }
    .modal-close:hover { background: var(--bg-page); }
    .modal-body   { padding: 1.25rem; }
    .modal-footer { padding: 1rem 1.25rem; border-top: 1px solid var(--border); display: flex; gap: .6rem; justify-content: flex-end; }
</style>
@endpush

@section('content')

{{-- ── Page Header ─────────────────────────────────────────────────────── --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Board Request Custom</h1>
        <p class="page-subtitle">Pantau dan kelola permintaan furnitur custom dari pelanggan.</p>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════════════
     KANBAN BOARD — 4 Kolom: Menunggu | Revisi | Disetujui | Ditolak
     ════════════════════════════════════════════════════════════════════════ --}}
<div class="kanban-board">

    @php
        $konfigKolom = [
            'Menunggu Persetujuan' => ['kelas' => 'col-menunggu',  'ikon' => 'Review'],
            'Revisi'               => ['kelas' => 'col-revisi',    'ikon' => 'Revisi'],
            'Disetujui'            => ['kelas' => 'col-disetujui', 'ikon' => 'Siap Produksi'],
            'Ditolak'              => ['kelas' => 'col-ditolak',   'ikon' => 'Ditolak'],
        ];
    @endphp

    @foreach ($kanban as $status => $requests)
    @php $cfg = $konfigKolom[$status]; @endphp

    <div class="kanban-column {{ $cfg['kelas'] }}" id="col-{{ Str::slug($status) }}">

        {{-- Header Kolom --}}
        <div class="kanban-column-header">
            <span class="kanban-column-title">{{ $status }}</span>
            <span class="kanban-count">{{ $requests->count() }}</span>
        </div>

        {{-- Kartu-kartu Request --}}
        <div class="kanban-cards">
            @forelse ($requests as $req)
            <div class="req-card" id="req-{{ $req->id_request }}">

                <div class="req-card-top">
                    {{-- Thumbnail gambar referensi --}}
                    <div class="req-thumb">
                        @if ($req->gambar_referensi)
                            <img src="{{ asset('storage/' . $req->gambar_referensi) }}" alt="Referensi {{ $req->id_request }}">
                        @else
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        @endif
                    </div>

                    {{-- Info Request --}}
                    <div style="flex:1;min-width:0">
                        <div class="req-id">REQ-{{ str_pad($req->id_request, 4, '0', STR_PAD_LEFT) }}</div>
                        <div class="req-pelanggan">{{ $req->pelanggan?->nama_lengkap ?? 'Pelanggan #' . $req->id_pelanggan }}</div>
                    </div>
                </div>

                {{-- Deskripsi singkat --}}
                @if ($req->catatan_desain)
                <p class="req-deskripsi">{{ $req->catatan_desain }}</p>
                @endif

                {{-- Footer: Tanggal + Tombol Aksi --}}
                <div class="req-card-footer">
                    <div class="req-date">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ $req->tgl_request->format('d M Y') }}
                    </div>
                    <div style="display:flex; gap:.5rem">
                        <a href="{{ route('admin.request-custom.show', $req->id_request) }}" class="btn-review" style="color:var(--text-muted); border-color:var(--border); background:white" title="Lihat Detail">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        <button
                            class="btn-review"
                            onclick="bukaModalStatus({{ $req->id_request }}, '{{ $status }}')"
                            aria-label="Update status request {{ $req->id_request }}"
                        >
                            {{ $cfg['ikon'] }}
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="kanban-empty">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto .5rem;display:block;opacity:.4"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Tidak ada request
            </div>
            @endforelse
        </div>

    </div>
    @endforeach

</div>

{{-- ════════════════════════════════════════════════════════════════════════
     MODAL — Update Status Request
     ════════════════════════════════════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-overlay" onclick="tutupModal()">
    <div class="modal" onclick="event.stopPropagation()" role="dialog" aria-modal="true" aria-labelledby="modal-req-title">
        <div class="modal-header">
            <h2 class="modal-title" id="modal-req-title">Update Status Request</h2>
            <button class="modal-close" onclick="tutupModal()" aria-label="Tutup modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" id="form-update-req">
            @csrf @method('PATCH')

            <div class="modal-body">
                <p style="font-size:.845rem;color:var(--text-sub);margin-bottom:1rem">
                    Request: <strong id="modal-req-id" style="color:var(--text-h);font-family:monospace"></strong>
                </p>

                {{-- Status baru --}}
                <div class="form-group">
                    <label class="form-label" for="modal-status-revisi">Status Baru <span class="required">*</span></label>
                    <select id="modal-status-revisi" name="status_revisi" class="form-control" required>
                        @foreach ($statusOptions as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estimasi harga --}}
                <div class="form-group">
                    <label class="form-label" for="modal-estimasi">Estimasi Harga (Rp) <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                    <input type="number" id="modal-estimasi" name="estimasi_harga" class="form-control" placeholder="0" min="0">
                </div>

                {{-- Catatan Admin --}}
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label" for="modal-catatan">Catatan Admin <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                    <textarea id="modal-catatan" name="catatan_admin" class="form-control" rows="3" placeholder="Feedback, revisi yang diminta, alasan penolakan, dll..."></textarea>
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
    function bukaModalStatus(idRequest, statusSaat) {
        const noReq = 'REQ-' + String(idRequest).padStart(4, '0');
        document.getElementById('modal-req-id').textContent       = noReq;
        document.getElementById('modal-status-revisi').value      = statusSaat;
        document.getElementById('modal-estimasi').value           = '';
        document.getElementById('modal-catatan').value            = '';
        document.getElementById('form-update-req').action         = `/admin/request-custom/${idRequest}/status`;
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
