@extends('layouts.app')

@section('title', 'Detail Request Custom')
@section('breadcrumb-parent', 'Request Custom')
@section('breadcrumb', 'Detail')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem">
    <div>
        <h1 class="page-title">Request #REQ-{{ str_pad($requestModel->id_request, 4, '0', STR_PAD_LEFT) }}</h1>
        <p class="page-subtitle">Detail permintaan custom mebel dan tracking produksi.</p>
    </div>
    <a href="{{ route('admin.request-custom.index') }}" class="btn-secondary">Kembali ke Kanban</a>
</div>

@if(session('success'))
<div class="alert alert-success" style="margin-bottom:1rem; padding:1rem; background:var(--green-100); color:var(--green-800); border-radius:var(--radius-md)">
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    {{-- Info Request --}}
    <div class="card" style="padding: 1.5rem;">
        <h3 style="font-size: 1.1rem; margin-top:0; border-bottom:1px solid var(--border); padding-bottom:1rem; margin-bottom:1rem;">Informasi Permintaan</h3>
        
        <div style="display: flex; gap: 1.5rem;">
            @if($requestModel->gambar_referensi)
            <div style="width:200px; border-radius:var(--radius-md); overflow:hidden; border:1px solid var(--border)">
                <img src="{{ asset('storage/' . $requestModel->gambar_referensi) }}" style="width:100%; height:auto; display:block">
            </div>
            @endif
            
            <div style="flex: 1;">
                <p><strong>Judul Request:</strong> {{ $requestModel->judul_request ?? '-' }}</p>
                <p><strong>Pelanggan:</strong> {{ $requestModel->pelanggan?->nama_lengkap ?? '-' }}</p>
                <p><strong>Tanggal:</strong> {{ $requestModel->tgl_request->format('d M Y H:i') }}</p>
                <p><strong>Deskripsi / Catatan Desain:</strong><br>
                    <span style="color:var(--text-sub)">{{ $requestModel->catatan_desain }}</span>
                </p>
            </div>
        </div>

        <div style="margin-top: 2rem; border-top:1px solid var(--border); padding-top:1rem;">
            <h4>Hasil Review Admin</h4>
            <p><strong>Estimasi Harga:</strong> Rp {{ number_format($requestModel->estimasi_harga, 0, ',', '.') }}</p>
            <p><strong>Catatan Admin:</strong> <br><span style="color:var(--text-sub)">{{ $requestModel->catatan_admin ?? 'Belum ada catatan' }}</span></p>
        </div>
    </div>

    {{-- Tracking Panel --}}
    <div>
        <div class="card" style="padding: 1.5rem; margin-bottom:1.5rem">
            <h3 style="font-size: 1rem; margin-top:0; margin-bottom:1rem">Status Persetujuan (Kanban)</h3>
            <span class="badge badge-primary" style="font-size:1rem; padding:.4rem .8rem">{{ $requestModel->status_revisi }}</span>
            <p style="font-size:.8rem; color:var(--text-muted); margin-top:.5rem">Untuk mengubah status persetujuan, silakan gunakan fitur Kanban Board di halaman depan.</p>
        </div>

        @if($requestModel->status_revisi === 'Disetujui')
        <div class="card" style="padding: 1.5rem; background: var(--bg-page)">
            <h3 style="font-size: 1rem; margin-top:0; margin-bottom:1rem">Tahapan Produksi</h3>
            <div style="margin-bottom: 1rem">
                <strong>Status Saat Ini:</strong><br>
                <span class="badge badge-success" style="font-size:1rem; margin-top:.3rem; padding:.4rem .8rem">{{ $requestModel->status_produksi ?? 'Belum Ditentukan' }}</span>
            </div>

            <form action="{{ route('admin.request-custom.updateProduksi', $requestModel->id_request) }}" method="POST">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label class="form-label">Update Tahapan</label>
                    <select name="status_produksi" class="form-control">
                        @foreach($statusProduksi as $sp)
                            <option value="{{ $sp }}" {{ $requestModel->status_produksi == $sp ? 'selected' : '' }}>{{ $sp }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width:100%">Update Produksi</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
