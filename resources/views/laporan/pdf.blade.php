<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Laundry</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .header-container {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .logo-box {
            width: 45px;
            height: 45px;
            background-color: #0f172a;
            color: #ffffff;
            border-radius: 12px;
            text-align: center;
            line-height: 45px;
            font-weight: 800;
            font-size: 20px;
            display: inline-block;
        }
        .brand-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0;
            text-transform: uppercase;
        }
        .brand-tagline {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
            font-weight: 500;
        }
        .doc-title {
            text-align: right;
            vertical-align: bottom;
        }
        .doc-title h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            color: #2b3e60;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            margin: 3px 0 0 0;
            font-size: 10px;
            color: #64748b;
        }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin-bottom: 24px;
            margin-left: -10px;
            margin-right: -10px;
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
            padding: 10px 12px;
            border-bottom: 1px solid #cbd5e1;
            text-align: left;
        }
        .data-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 10.5px;
        }
        .data-table tr:nth-child(even) {
            background-color: #fafafa;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.3px;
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
        }
        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
        }
        .signature-space {
            height: 60px;
        }

        .no-print {
            margin-bottom: 16px;
        }
        @media print {
            .no-print { display: none; }
        }
        .logo-pdf {
    height: 65px !important;
    width: auto !important;
    object-fit: contain;
}
.header-table {
    width: 100%;
    border-bottom: 2px solid #0f172a;
    padding-bottom: 12px;
    margin-bottom: 20px;
}
body { font-family: sans-serif; color: #1e293b; margin: 0; padding: 10px; }
        .header-table { width: 100%; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 15px; }
        .logo-pdf { height: 45px; width: auto; max-width: 180px; object-contain: fit; }
        .report-title { text-align: right; font-size: 11px; color: #64748b; }
        
        @media print {
            .no-print { display: none !important; }
            .logo-pdf { height: 45px !important; width: auto !important; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="text-align: right;">
        <button onclick="window.print()" style="padding: 8px 18px; background: #0f172a; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer;">
            🖨 Print / Download PDF
        </button>
    </div>

    <div class="header-container">
        <table class="header-table">
    <tr>
        <td style="vertical-align: middle;">
            <img src="{{ asset('images/logo.png') }}" class="logo-pdf" alt="Logo Laundry">
        </td>
        <td style="text-align: right; vertical-align: middle;">
            <strong style="font-size: 15px; color: #0f172a; text-transform: uppercase;">LAPORAN KEUANGAN TRANSAKSI</strong><br>
            <span style="font-size: 11px; color: #64748b;">Dicetak: {{ date('d M Y H:i') }} WIB</span>
        </td>
    </tr>
</table>
    </div>

    <table class="summary-table">
        <tr>
            <td width="33%">
                <div class="summary-card">
                    <div class="summary-label">Total Pendapatan </div>
                    <div class="summary-value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33%">
                <div class="summary-card">
                    <div class="summary-label">Total Piutang </div>
                    <div class="summary-value text-danger">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                </div>
            </td>
            <td width="33%">
                <div class="summary-card">
                    <div class="summary-label">Total Transaksi</div>
                    <div class="summary-value">{{ $transaksi->count() }} Orderan</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="15%">TGL TRANSAKSI</th>
                <th width="12%">KODE TRX</th>
                <th width="18%">PELANGGAN</th>
                <th width="22%">PAKET LAYANAN</th>
                <th width="10%">KASIR</th>
                <th width="10%">STATUS BAYAR</th>
                <th width="12%" style="text-align: right;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $t)
                <tr>
                    <td style="text-align: center; color: #64748b;">{{ $index + 1 }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td><b>#{{ substr($t->kode_transaksi, -5) }}</b></td>
                    <td><b>{{ $t->pelanggan->nama }}</b></td>
                    <td>{{ $t->layanan->nama_layanan }} ({{ $t->berat_kg }} kg)</td>
                    <td style="color: #64748b;">{{ $t->user->name }}</td>
                    <td>
                        <span class="badge {{ $t->status_bayar == 'lunas' ? 'badge-lunas' : 'badge-belum-bayar' }}">
                            {{ strtoupper(str_replace('_', ' ', $t->status_bayar)) }}
                        </span>
                    </td>
                    <td style="text-align: right; font-weight: 700;">Rp{{ number_format($t->total_bayar, 0, ',', '.') }}</td>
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
            <p style="margin: 0; font-size: 10px; color: #64748b;">Disetujui oleh,</p>
            <p style="margin: 4px 0 0 0; font-weight: 700; color: #0f172a;">Owner / Manager Laundry</p>
            <div class="signature-space"></div>
            <p style="margin: 0; font-weight: 700; text-decoration: underline;">( ________________________ )</p>
        </div>
    </div>

</body>
</html>