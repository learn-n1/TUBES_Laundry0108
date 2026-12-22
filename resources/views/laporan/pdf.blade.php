<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo1.png') }}">
    <title>Laporan Keuangan - Laundry Shazam</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 10px;
            background: #fff;
        }

        .header-container {
            width: 100%;
            margin-bottom: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #0f172a;
        }
        .header-table td {
            padding-bottom: 12px;
            vertical-align: bottom;
        }
        .logo-pdf {
            height: 44px;
            width: auto;
            max-width: 180px;
            object-fit: contain;
            display: block;
        }
        .store-info {
            margin-top: 6px;
            font-size: 9.5px;
            color: #334155;
            line-height: 1.4;
        }

        .summary-table {
            width: calc(100% + 20px);
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 0 -10px 24px -10px;
        }
        .summary-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
        }
        .summary-label {
            font-size: 9px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }
        .summary-value.text-danger {
            color: #e11d48;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .data-table th {
            background: #f1f5f9;
            color: #475569;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 8px;
            border-bottom: 1px solid #cbd5e1;
            text-align: left;
            white-space: nowrap;
        }
        .data-table td {
            padding: 9px 8px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 10.5px;
        }
        .data-table tr:nth-child(even) {
            background-color: #fafafa;
        }
        .nowrap {
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        .badge-lunas {
            background-color: #dcfce7;
            color: #15803d;
        }
        .badge-belum-bayar {
            background-color: #ffe4e6;
            color: #be123c;
        }

        .signature-section {
            margin-top: 40px;
            width: 100%;
            overflow: hidden;
        }
        .signature-box {
            float: right;
            width: 230px;
            text-align: center;
        }
        .signature-space {
            height: 60px;
        }

        .no-print {
            margin-bottom: 16px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            .logo-pdf {
                height: 42px !important;
                width: auto !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button type="button" onclick="window.print()" style="padding: 8px 18px; background: #0f172a; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer;">
            🖨 Cetak / Simpan PDF
        </button>
    </div>

    <div class="header-container">
        <table class="header-table">
            <tr>
                <td width="58%">
                    <img src="{{ asset('images/logo.png') }}" class="logo-pdf" alt="Logo Laundry Shazam">
                    <div class="store-info">
                        <strong style="font-size: 12px; color: #0f172a;">Laundry Shazam</strong> &bull; Berdiri sejak 2016<br>
                        Jl. Rw. Binong No.14A 2, RT.2/RW.10, Lubang Buaya,<br>
                        Cipayung, Jakarta Timur 13810 &bull; 08.00–20.00 WIB
                    </div>
                </td>
                <td width="42%" style="text-align: right;">
                    <strong style="font-size: 14px; color: #0f172a; text-transform: uppercase;">LAPORAN KEUANGAN TRANSAKSI</strong><br>
                    @if(!empty($startDate) && !empty($endDate))
                        <span style="font-size: 10px; color: #475569;">Periode: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</span><br>
                    @endif
                    <span style="font-size: 10px; color: #64748b;">Dicetak: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d M Y H:i') }} WIB</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-table">
        <tr>
            <td width="33.33%">
                <div class="summary-card">
                    <div class="summary-label">Total Pendapatan</div>
                    <div class="summary-value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33.33%">
                <div class="summary-card">
                    <div class="summary-label">Total Piutang</div>
                    <div class="summary-value text-danger">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33.33%">
                <div class="summary-card">
                    <div class="summary-label">Total Transaksi</div>
                    <div class="summary-value">{{ $transaksi->count() }} Pesanan</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%" style="text-align: center;">NO</th>
                <th width="14%">TGL TRANSAKSI</th>
                <th width="10%">KODE</th>
                <th width="17%">PELANGGAN</th>
                <th width="22%">PAKET LAYANAN</th>
                <th width="10%">KASIR</th>
                <th width="11%">STATUS BAYAR</th>
                <th width="12%" style="text-align: right;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $t)
                <tr>
                    <td style="text-align: center; color: #64748b;">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td class="nowrap"><b>#{{ ltrim(substr($t->kode_transaksi, -5), '-') }}</b></td>
                    <td><b>{{ $t->pelanggan?->nama ?? '-' }}</b></td>
                    <td>{{ $t->layanan?->nama_layanan ?? '-' }} <span class="nowrap">({{ $t->berat_kg }} kg)</span></td>
                    <td style="color: #64748b;">{{ $t->user?->name ?? '-' }}</td>
                    <td class="nowrap">
                        <span class="badge {{ $t->status_bayar == 'lunas' ? 'badge-lunas' : 'badge-belum-bayar' }}">
                            {{ strtoupper(str_replace('_', ' ', $t->status_bayar)) }}
                        </span>
                    </td>
                    <td class="nowrap" style="text-align: right; font-weight: 700;">Rp{{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #94a3b8; padding: 20px;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature-section">
        <div class="signature-box">
            <p style="margin: 0; font-size: 10px; color: #64748b;">Jakarta Timur, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p style="margin: 2px 0 0 0; font-size: 10px; color: #64748b;">Disetujui oleh,</p>
            <p style="margin: 4px 0 0 0; font-weight: 700; color: #0f172a;">Pemilik Laundry Shazam</p>
            <div class="signature-space"></div>
            <p style="margin: 0; font-weight: 700; text-decoration: underline;">Pak Jawa</p>
        </div>
    </div>

</body>
</html>