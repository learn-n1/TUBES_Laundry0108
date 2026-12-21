<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo1.png') }}">
    <title>Struk Transaksi #{{ $transaksi->kode_transaksi }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            width: 72mm;
            margin: 0 auto;
            padding: 8px 4px;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-lg { font-size: 14px; }

        .divider {
            border-bottom: 1px dashed #000;
            margin: 6px 0;
        }

        .table-item {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0;
        }
        .table-item td {
            vertical-align: top;
            padding: 2px 0;
        }

        .btn-print {
            margin-bottom: 12px;
            padding: 6px 16px;
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-family: sans-serif;
            font-size: 12px;
            font-weight: bold;
        }

        @media print {
            .no-print { display: none !important; }
            body { width: 100%; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print text-center">
        <button onclick="window.print()" class="btn-print">🖨 CETAK NOTA SEKARANG</button>
    </div>

    <div class="text-center">
        <div class="font-bold text-lg">{{ strtoupper(config('app.name', 'Sistem Laundry')) }}</div>
        <div>Bersih, Wangi &amp; Cepat</div>
        <div>Jl. Minangkabau No. 12, Jakarta</div>
        <div>Telp/WA: 0812-3456-7890</div>
    </div>

    <div class="divider"></div>

    <table class="table-item">
        <tr>
            <td>No. Nota</td>
            <td>:</td>
            <td class="font-bold text-right">#{{ substr($transaksi->kode_transaksi, -8) }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td class="text-right">{{ now()->format('d/m/y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>:</td>
            <td class="text-right">{{ $transaksi->user->name }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td>:</td>
            <td class="font-bold text-right">{{ $transaksi->pelanggan->nama }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="table-item">
        <tr>
            <td class="font-bold" colspan="2">{{ $transaksi->layanan->nama_layanan }}</td>
        </tr>
        <tr>
            <td>{{ $transaksi->berat_kg }} kg x Rp{{ number_format($transaksi->layanan->harga_per_kg, 0, ',', '.') }}</td>
            <td class="text-right font-bold">Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
        </tr>
    </table>

    @if($transaksi->catatan)
        <div style="font-size: 10px; font-style: italic;">Catatan: {{ $transaksi->catatan }}</div>
    @endif

    <div class="divider"></div>

    <table class="table-item">
        <tr>
            <td class="font-bold text-lg">TOTAL</td>
            <td class="font-bold text-lg text-right">Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Status Bayar</td>
            <td class="font-bold text-right">
                [{{ strtoupper(str_replace('_', ' ', $transaksi->status_bayar)) }}]
            </td>
        </tr>
        <tr>
            <td>Status Cucian</td>
            <td class="font-bold text-right">
                [{{ strtoupper(str_replace('_', ' ', $transaksi->status)) }}]
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 9px; margin-top: 6px;">
        <div class="font-bold">TERIMA KASIH ATAS KUNJUNGAN ANDA</div>
        <div>Barang yang tidak diambil dalam 30 hari di luar tanggung jawab kami.</div>
    </div>

</body>
</html>