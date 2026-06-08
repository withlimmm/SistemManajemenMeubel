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

@php
    $totalDibayar = $pesanan->riwayatPembayaran->where('status_verifikasi', 'Diterima')->sum('nominal');
    $sisaTagihan = max(0, $pesanan->grand_total - $totalDibayar);
@endphp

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
                    <tr style="font-size: 1.1rem; color: var(--text-main)">
                        <td style="padding: .5rem 0; font-weight:bold; border-top: 2px solid var(--border)">GRAND TOTAL:</td>
                        <td style="padding: .5rem 0; font-weight:bold; border-top: 2px solid var(--border)">Rp {{ number_format($pesanan->grand_total, 0, ',', '.') }}</td>
                    </tr>
                    @if($totalDibayar > 0)
                    <tr>
                        <td style="padding: .5rem 0; color: var(--green-600)">Total Terbayar:</td>
                        <td style="padding: .5rem 0; font-weight:600; color: var(--green-600)">- Rp {{ number_format($totalDibayar, 0, ',', '.') }}</td>
                    </tr>
                    <tr style="font-size: 1.2rem; color: var(--red-600)">
                        <td style="padding: .5rem 0; font-weight:bold; border-top: 2px dashed var(--border)">SISA TAGIHAN:</td>
                        <td style="padding: .5rem 0; font-weight:bold; border-top: 2px dashed var(--border)">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</td>
                    </tr>
                    @endif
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
                @if($totalDibayar > 0)
                <div style="font-size:.8rem; margin-top:.3rem; color:var(--green-700)">Terbayar: Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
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

        {{-- Form Input Pembayaran Manual --}}
        @if($pesanan->status_pembayaran !== 'Lunas' && $pesanan->status_pesanan !== 'Dibatalkan' && $pesanan->status_pesanan !== 'Menunggu Ongkir')
        <div class="card" style="margin-bottom: 1.5rem; padding: 1.5rem;">
            <h3 style="font-size: 1rem; margin-top:0; margin-bottom: 1rem; color:var(--blue-700)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px; margin-top:-2px"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                Input Pembayaran Manual
            </h3>
            <p style="font-size: .8rem; color:var(--text-muted); margin-bottom: 1rem;">Gunakan ini jika pelanggan membayar DP atau melunasi pesanan secara tunai (Cash/COD).</p>
            
            @if ($errors->any())
                <div style="background: var(--orange-100); color: var(--orange-800); padding: .8rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: .85rem;">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.pesanan.inputPembayaranManual', $pesanan->id_pesanan) }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: .8rem">
                    <label class="form-label" style="font-size: .8rem">Tipe Pembayaran</label>
                    <select name="tipe_pembayaran" class="form-control" required style="padding: .4rem; font-size: .85rem">
                        <option value="">Pilih...</option>
                        @if($totalDibayar == 0)
                            <option value="DP" {{ old('tipe_pembayaran') == 'DP' ? 'selected' : '' }}>DP (Down Payment)</option>
                        @endif
                        <option value="Pelunasan" {{ old('tipe_pembayaran') == 'Pelunasan' ? 'selected' : '' }}>
                            {{ $totalDibayar > 0 ? 'Pelunasan (Sisa Bayar)' : 'Bayar Lunas' }}
                        </option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: .8rem">
                    <label class="form-label" style="font-size: .8rem">Nominal Pembayaran (Rp)</label>
                    <input type="text" id="input-nominal-display" class="form-control" placeholder="Contoh: 500.000" required style="padding: .4rem; font-size: .85rem">
                    <input type="hidden" name="nominal" id="input-nominal-hidden">
                    <div style="font-size: .8rem; color:var(--red-600); margin-top: 5px; font-weight:500">Sisa tagihan yang harus dilunasi: Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</div>
                </div>
                <div class="form-group" style="margin-bottom: 1rem">
                    <label class="form-label" style="font-size: .8rem">Catatan (Opsional)</label>
                    <input type="text" name="catatan_admin" class="form-control" placeholder="Cth: Bayar tunai di toko" style="padding: .4rem; font-size: .85rem">
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; padding: .5rem">Simpan Pembayaran</button>
            </form>
            <script>
                document.getElementById('input-nominal-display').addEventListener('input', function(e) {
                    let value = this.value.replace(/\D/g, '');
                    const maxVal = {{ $sisaTagihan }};
                    
                    if (value !== '' && parseInt(value, 10) > maxVal) {
                        value = maxVal.toString();
                    }

                    document.getElementById('input-nominal-hidden').value = value;
                    if(value) {
                        this.value = parseInt(value, 10).toLocaleString('id-ID');
                    } else {
                        this.value = '';
                    }
                });
            </script>
        </div>
        @endif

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
