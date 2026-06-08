<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan UD. Barokah</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a3a2a; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; color: #1a3a2a; margin: 0; }
        .subtitle { font-size: 12px; color: #666; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f0eb; color: #1a3a2a; font-size: 11px; text-transform: uppercase; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">UD. BAROKAH JATIROTO</h1>
        <p class="subtitle">Laporan Penjualan Periode: {{ date('F', mktime(0,0,0,$bulan,1)) }} {{ $tahun }}</p>
        @if(request('status'))
        <p class="subtitle" style="font-style: italic;">Filter: Status {{ request('status') }}</p>
        @endif
    </div>

    <table style="width:100%; border:none; margin-bottom:20px;">
        <tr>
            <td style="border:1px solid #ddd; padding:10px; text-align:center;">
                <div style="font-size:10px; color:#666; margin-bottom:3px;">Total Omzet (Pesanan Masuk)</div>
                <div style="font-size:14px; font-weight:bold; color:#1e3a8a">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            </td>
            <td style="border:1px solid #ddd; padding:10px; text-align:center; background:#f0fdf4">
                <div style="font-size:10px; color:#666; margin-bottom:3px;">Uang Tunai Masuk (DP+Lunas)</div>
                <div style="font-size:14px; font-weight:bold; color:#166534">Rp {{ number_format($uangMasuk, 0, ',', '.') }}</div>
            </td>
            <td style="border:1px solid #ddd; padding:10px; text-align:center; background:#fef2f2">
                <div style="font-size:10px; color:#666; margin-bottom:3px;">Piutang (Sisa Tagihan)</div>
                <div style="font-size:14px; font-weight:bold; color:#991b1b">Rp {{ number_format($piutang, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="12%">Tanggal</th>
                <th width="12%">ID Pesanan</th>
                <th width="20%">Pelanggan</th>
                <th width="12%">Stts Pesanan</th>
                <th width="12%">Stts Bayar</th>
                <th width="10%" class="text-right">Total</th>
                <th width="10%" class="text-right">Terbayar</th>
                <th width="12%" class="text-right">Sisa Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $p)
            @php
                $terbayar = $p->riwayatPembayaran->sum('nominal');
                $sisa = max(0, $p->grand_total - $terbayar);
            @endphp
            <tr>
                <td>{{ $p->tgl_pesanan->format('d/m/y') }}</td>
                <td>{{ $p->id_pesanan }}</td>
                <td>{{ $p->pelanggan?->nama_lengkap ?? '-' }}</td>
                <td>{{ $p->status_pesanan }}</td>
                <td>{{ $p->status_pembayaran }}</td>
                <td class="text-right">{{ number_format($p->grand_total, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($terbayar, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($sisa, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PENDAPATAN DIAKUI (PESANAN SELESAI):</td>
                <td colspan="3" class="text-center">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:40px;text-align:right">
        <p>Jatiroto, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>Admin UD. Barokah</strong></p>
    </div>
</body>
</html>
