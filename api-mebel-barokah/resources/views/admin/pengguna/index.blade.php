@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('breadcrumb-parent', 'Manajemen')
@section('breadcrumb', 'Pengguna')

@push('styles')
<style>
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
    .action-icon-btn.success:hover { background: #d1fae5; color: #047857; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Data Pengguna</h1>
        <p class="page-subtitle">Kelola semua pengguna sistem (Admin & Pelanggan).</p>
    </div>
</div>

<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <span class="card-title">Daftar Pengguna ({{ $penggunas->total() }})</span>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.pengguna.index') }}" class="btn-secondary {{ $status == 'active' ? 'active' : '' }}" style="{{ $status == 'active' ? 'border: 2px solid var(--primary-color)' : '' }}">Aktif</a>
            <a href="{{ route('admin.pengguna.index', ['status' => 'trashed']) }}" class="btn-secondary {{ $status == 'trashed' ? 'active' : '' }}" style="{{ $status == 'trashed' ? 'border: 2px solid var(--primary-color)' : '' }}">Dihapus (Trash)</a>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Informasi Pengguna</th>
                <th>Role</th>
                <th>Status</th>
                <th>Terakhir Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penggunas as $index => $item)
            <tr>
                <td style="color:var(--text-muted);width:40px">
                    {{ $penggunas->firstItem() + $index }}
                </td>
                <td>
                    <div style="font-weight:600;color:var(--text-h)">{{ $item->nama_lengkap ?? $item->username }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted)">{{ $item->email ?? '-' }}</div>
                </td>
                <td>
                    @if ($item->role === 'admin')
                        <span class="badge" style="background:#e0e7ff;color:#3730a3">Admin</span>
                    @else
                        <span class="badge badge-secondary">Pelanggan</span>
                    @endif
                </td>
                <td>
                    @if ($item->trashed())
                        <span class="badge badge-secondary">Terhapus (Soft Delete)</span>
                    @elseif ($item->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-secondary">Nonaktif</span>
                    @endif
                </td>
                <td>
                    {{ $item->last_login_at ? $item->last_login_at->format('d M Y H:i') : '-' }}
                </td>
                <td>
                    <div style="display:flex;gap:.4rem;align-items:center">
                        @if ($item->trashed())
                            {{-- Restore Button --}}
                            <form method="POST" action="{{ route('admin.pengguna.restore', $item->id_user) }}">
                                @csrf
                                <button type="submit" class="action-icon-btn success" title="Restore" aria-label="Restore">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                </button>
                            </form>

                            {{-- Force Delete Button --}}
                            <form method="POST" action="{{ route('admin.pengguna.forceDelete', $item->id_user) }}" onsubmit="return confirm('Hapus permanen pengguna ini? Data tidak dapat dikembalikan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-icon-btn danger" title="Hapus Permanen" aria-label="Hapus Permanen">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                </button>
                            </form>
                        @else
                            {{-- Soft Delete Button --}}
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $item->id_user) }}" onsubmit="return confirm('Pindahkan pengguna ke tempat sampah (Soft Delete)?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-icon-btn danger" title="Soft Delete" aria-label="Soft Delete">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <h3>Belum ada data pengguna</h3>
                        <p>Tidak ada pengguna yang ditemukan dalam status ini.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if ($penggunas->hasPages())
    <div class="pagination-wrap">
        <span>Menampilkan {{ $penggunas->firstItem() }}–{{ $penggunas->lastItem() }} dari {{ $penggunas->total() }} pengguna</span>
        <div class="pagination">
            @if ($penggunas->onFirstPage())
                <span class="page-btn disabled">‹</span>
            @else
                <a href="{{ $penggunas->appends(['status' => $status])->previousPageUrl() }}" class="page-btn">‹</a>
            @endif

            @foreach ($penggunas->appends(['status' => $status])->getUrlRange(1, $penggunas->lastPage()) as $page => $url)
                @if ($page == $penggunas->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                @endif
            @endforeach

            @if ($penggunas->hasMorePages())
                <a href="{{ $penggunas->appends(['status' => $status])->nextPageUrl() }}" class="page-btn">›</a>
            @else
                <span class="page-btn disabled">›</span>
            @endif
        </div>
    </div>
    @endif
</div>

@endsection
