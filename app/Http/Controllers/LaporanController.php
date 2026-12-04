<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $transaksiQuery = Transaksi::with(['pelanggan', 'layanan', 'user'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $transaksi = (clone $transaksiQuery)->latest()->get();

        $totalPemasukan = (clone $transaksiQuery)->where('status_bayar', 'lunas')->sum('total_bayar');
        $totalPiutang = (clone $transaksiQuery)->where('status_bayar', 'belum_bayar')->sum('total_bayar');
        $totalOrder = $transaksi->count();

        return view('laporan.index', compact('transaksi', 'totalPemasukan', 'totalPiutang', 'totalOrder', 'startDate', 'endDate'));
    }

    public function cetakPdf(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $totalPemasukan = $transaksi->where('status_bayar', 'lunas')->sum('total_bayar');
        $totalPiutang = $transaksi->where('status_bayar', 'belum_bayar')->sum('total_bayar');

        return view('laporan.pdf', compact('transaksi', 'totalPemasukan', 'totalPiutang', 'startDate', 'endDate'));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->endOfMonth()->format('Y-m-d'));

        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])
            ->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->latest()
            ->get();

        $fileName = 'Rekap_Transaksi_Laundry_'.$startDate.'_to_'.$endDate.'.csv';

        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['NO', 'KODE TRANSAKSI', 'TANGGAL', 'NAMA PELANGGAN', 'NO HP', 'PAKET LAYANAN', 'BERAT (KG)', 'KARYAWAN', 'STATUS CUCIAN', 'STATUS BAYAR', 'TOTAL (RP)'];

        $callback = function () use ($transaksi, $columns) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($transaksi as $index => $t) {
                fputcsv($file, [
                    $index + 1,
                    $t->kode_transaksi,
                    $t->created_at->format('d/m/Y H:i'),
                    $t->pelanggan->nama,
                    $t->pelanggan->no_hp,
                    $t->layanan->nama_layanan,
                    $t->berat_kg,
                    $t->user->name,
                    strtoupper(str_replace('_', ' ', $t->status)),
                    strtoupper(str_replace('_', ' ', $t->status_bayar)),
                    $t->total_bayar,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
