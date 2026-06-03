@extends('layouts.app')

@section('title', 'Detail Pesanan')
@section('breadcrumb-parent', 'Pesanan')
@section('breadcrumb', 'Detail')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem">
    <div>
        <h1 class="page-title">Detail Pesanan #{{ $pesanan->id_pesanan }}</h1>
        <p class="page-subtitle">Rincian produk, ongkos kirim, dan riwayat pembayaran.</p>
    </div>
    <a href="{{ route('admin.pesanan.index') }}" class="btn-secondary">Kembali</a>
</div>

@if(session('success'))
<div class="alert alert-success" style="margin-bottom:1rem; padding:1rem; background:var(--green-100); color:var(--green-800); border-radius:var(--radius-md)">
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    {{-- Kolom Kiri --}}
    <div>
        {{-- Item Pesanan --}}
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="section-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border)">
                <h3 style="font-size: 1rem; margin:0">Item Pesanan</h3>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan->detailPesanan as $detail)
                    <tr>
                        <td>{{ $detail->produk?->nama_produk ?? 'Produk dihapus' }}</td>
                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td>{{ $detail->kuantitas }}</td>
                        <td style="font-weight:600">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding: 1.5rem; display: flex; justify-content: flex-end;">
                <table style="width: 300px; text-align: right;">
                    <tr>
                        <td style="padding: .5rem 0;">Total Harga Item:</td>
                        <td style="padding: .5rem 0; font-weight:600">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: .5rem 0;">Ongkos Kirim:</td>
                        <td style="padding: .5rem 0; font-weight:600">Rp {{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</td>
                    </tr>
                    <tr style="font-size: 1.2rem; color: var(--green-700)">
                        <td style="padding: .5rem 0; font-weight:bold; border-top: 2px solid var(--border)">GRAND TOTAL:</td>
                        <td style="padding: .5rem 0; font-weight:bold; border-top: 2px solid var(--border)">Rp {{ number_format($pesanan->grand_total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Riwayat Pembayaran --}}
        <div class="card">
            <div class="section-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border)">
                <h3 style="font-size: 1rem; margin:0">Riwayat & Bukti Pembayaran</h3>
            </div>
            <div style="padding: 1.5rem;">
                @if($pesanan->riwayatPembayaran && $pesanan->riwayatPembayaran->count() > 0)
                    @foreach($pesanan->riwayatPembayaran as $bayar)
                    <div style="border: 1px solid var(--border); padding: 1rem; border-radius: var(--radius); margin-bottom: 1rem;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                            <strong>{{ $bayar->tipe_pembayaran }} - Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</strong>
                            <span class="badge {{ $bayar->status_verifikasi == 'Diterima' ? 'badge-success' : ($bayar->status_verifikasi == 'Menunggu' ? 'badge-warning' : 'badge-danger') }}">{{ $bayar->status_verifikasi }}</span>
                        </div>
                        <p style="font-size:.8rem; color:var(--text-muted)">Diunggah pada: {{ $bayar->tgl_pembayaran->format('d M Y H:i') }}</p>
                        @if($bayar->bukti_transfer)
                            <a href="{{ asset('storage/' . $bayar->bukti_transfer) }}" target="_blank" style="display:inline-block; margin-top:.5rem; font-size:.85rem; color:var(--blue-600)">Lihat Bukti Transfer</a>
                        @endif

                        @if($bayar->status_verifikasi == 'Menunggu')
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed var(--border)">
                                <form action="{{ route('admin.pembayaran.verifikasi', $bayar->id_pembayaran) }}" method="POST" style="display:flex; gap:.5rem">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_verifikasi" value="Diterima">
                                    <button class="btn-primary" type="submit" style="padding:.4rem .8rem; font-size:.8rem">Terima Pembayaran</button>
                                </form>
                                <form action="{{ route('admin.pembayaran.verifikasi', $bayar->id_pembayaran) }}" method="POST" style="display:flex; gap:.5rem; margin-top:.5rem">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_verifikasi" value="Ditolak">
                                    <input type="text" name="catatan_admin" class="form-control" placeholder="Alasan penolakan..." style="padding:.3rem; font-size:.8rem" required>
                                    <button class="btn-secondary" style="color:var(--red-600); padding:.4rem .8rem; font-size:.8rem" type="submit">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <p style="color:var(--text-muted); text-align:center;">Belum ada riwayat pembayaran yang diunggah.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Kolom Kanan --}}
    <div>
        {{-- Status Panel --}}
        <div class="card" style="margin-bottom: 1.5rem; padding: 1.5rem;">
            <h3 style="font-size: 1rem; margin-top:0; margin-bottom: 1rem;">Status Saat Ini</h3>
            
            <div style="margin-bottom: 1rem;">
                <div style="font-size:.8rem; color:var(--text-muted); margin-bottom:.3rem">Status Pesanan:</div>
                <span class="badge badge-primary" style="font-size:.9rem">{{ $pesanan->status_pesanan }}</span>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <div style="font-size:.8rem; color:var(--text-muted); margin-bottom:.3rem">Status Pembayaran:</div>
                <span class="badge {{ $pesanan->status_pembayaran == 'Lunas' ? 'badge-success' : 'badge-warning' }}" style="font-size:.9rem">
                    {{ $pesanan->status_pembayaran }}
                </span>
                @if($pesanan->jumlah_dp > 0)
                <div style="font-size:.8rem; margin-top:.3rem; color:var(--green-700)">DP Masuk: Rp {{ number_format($pesanan->jumlah_dp, 0, ',', '.') }}</div>
                @endif
            </div>

            @if($pesanan->status_pesanan === 'Menunggu Ongkir')
            <div style="background:var(--bg-page); padding:1rem; border-radius:var(--radius-sm)">
                <h4 style="margin:0 0 .8rem; font-size:.9rem">Input Ongkos Kirim</h4>
                <form action="{{ route('admin.pesanan.updateOngkir', $pesanan->id_pesanan) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="number" name="ongkos_kirim" class="form-control" placeholder="Misal: 150000" style="margin-bottom:.5rem" required min="0">
                    <button class="btn-primary" style="width:100%">Simpan Ongkir</button>
                </form>
            </div>
            @endif
        </div>

        {{-- Info Pelanggan --}}
        <div class="card" style="padding: 1.5rem;">
            <h3 style="font-size: 1rem; margin-top:0; margin-bottom: 1rem;">Info Pelanggan & Pengiriman</h3>
            <div style="font-weight:600; margin-bottom:.3rem">{{ $pesanan->pelanggan?->nama_lengkap }}</div>
            <div style="font-size:.85rem; color:var(--text-sub); margin-bottom:1rem">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:.3rem"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                {{ $pesanan->pelanggan?->no_whatsapp }}
            </div>
            
            <div style="font-size:.8rem; color:var(--text-muted); margin-bottom:.3rem">Alamat Pengiriman:</div>
            <p style="font-size:.85rem; line-height:1.4; margin:0">
                {{ $pesanan->alamat_pengiriman }}
            </p>

            @if($pesanan->catatan_pesanan)
            <div style="margin-top:1rem; padding-top:1rem; border-top:1px solid var(--border)">
                <div style="font-size:.8rem; color:var(--text-muted); margin-bottom:.3rem">Catatan Pesanan:</div>
                <p style="font-size:.85rem; line-height:1.4; margin:0">{{ $pesanan->catatan_pesanan }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
