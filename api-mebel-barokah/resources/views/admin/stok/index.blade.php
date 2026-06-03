@extends('layouts.app')

@section('title', 'Riwayat Stok')
@section('breadcrumb-parent', 'Laporan & Audit')
@section('breadcrumb', 'Riwayat Stok')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem">
    <div>
        <h1 class="page-title">Riwayat & Penyesuaian Stok</h1>
        <p class="page-subtitle">Pantau pergerakan masuk dan keluarnya stok barang.</p>
    </div>
    <button type="button" class="btn-primary" onclick="openModal('modalStok')">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Penyesuaian Stok
    </button>
</div>

@if(session('success'))
<div class="alert alert-success" style="margin-bottom:1rem; padding:1rem; background:var(--green-100); color:var(--green-800); border-radius:var(--radius-md)">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger" style="margin-bottom:1rem; padding:1rem; background:var(--red-100); color:var(--red-800); border-radius:var(--radius-md)">
    {{ $errors->first() }}
</div>
@endif

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Stok Akhir</th>
                <th>Keterangan</th>
                <th>User/Admin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div style="font-weight:600">{{ $log->produk->nama_produk }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted)">{{ $log->produk->kualitas_kayu }}</div>
                </td>
                <td>
                    @if($log->tipe_transaksi == 'Masuk')
                        <span class="badge badge-success">Masuk</span>
                    @elseif($log->tipe_transaksi == 'Keluar')
                        <span class="badge badge-danger">Keluar</span>
                    @else
                        <span class="badge badge-warning">Penyesuaian</span>
                    @endif
                </td>
                <td style="font-weight:600">
                    {{ $log->tipe_transaksi == 'Keluar' ? '-' : ($log->tipe_transaksi == 'Masuk' ? '+' : '') }}{{ $log->jumlah }}
                </td>
                <td>{{ $log->stok_akhir }}</td>
                <td>{{ $log->keterangan ?? '-' }}</td>
                <td>{{ $log->user?->username ?? 'Sistem' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted)">Belum ada riwayat stok.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:1rem border-top:1px solid var(--border)">
        {{ $riwayat->links() }}
    </div>
</div>

{{-- Modal Penyesuaian Stok --}}
<div id="modalStok" class="modal">
    <div class="modal-content" style="max-width:500px">
        <div class="modal-header">
            <h3 class="modal-title">Penyesuaian Stok Baru</h3>
            <button class="btn-close" onclick="closeModal('modalStok')">×</button>
        </div>
        <form action="{{ route('admin.stok.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Pilih Produk</label>
                    <select name="id_produk" class="form-control" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($produk as $p)
                            <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tipe Transaksi</label>
                    <select name="tipe_transaksi" class="form-control" required>
                        <option value="Masuk">Masuk (Penambahan)</option>
                        <option value="Keluar">Keluar (Pengurangan)</option>
                        <option value="Penyesuaian">Penyesuaian (Timpa Stok Lama)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Misal: Barang retur, stok opname, dll"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalStok')">Batal</button>
                <button type="submit" class="btn-primary">Simpan Stok</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
    .modal.active { display: flex; }
    .modal-content { background: #fff; width: 100%; border-radius: var(--radius-lg); overflow: hidden; }
    .modal-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
    .modal-body { padding: 1.5rem; }
    .modal-footer { padding: 1.25rem 1.5rem; background: var(--bg-page); border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: .75rem; }
    .btn-close { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); }
</style>
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }
</script>
@endsection
