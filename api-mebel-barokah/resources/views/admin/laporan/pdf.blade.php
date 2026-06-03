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
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="15%">ID Pesanan</th>
                <th width="30%">Pelanggan</th>
                <th width="20%">Status</th>
                <th width="20%" class="text-right">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $p)
            <tr>
                <td>{{ $p->tgl_pesanan->format('d/m/Y') }}</td>
                <td>{{ $p->id_pesanan }}</td>
                <td>{{ $p->pelanggan?->nama_lengkap ?? '-' }}</td>
                <td>{{ $p->status_pesanan }}</td>
                <td class="text-right">Rp {{ number_format($p->grand_total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL PENDAPATAN (SELESAI):</td>
                <td class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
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
