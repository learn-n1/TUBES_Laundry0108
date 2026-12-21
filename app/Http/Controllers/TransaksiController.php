<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Supply;
use App\Models\Transaksi;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $range = $request->input('range', '7');

        $query = Transaksi::with(['pelanggan', 'layanan'])->latest();

        if ($user->role == 'pelanggan') {
            $query->whereHas('pelanggan', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('no_hp', $user->no_hp ?? '')
                    ->orWhere('nama', $user->name ?? '');
            });
        }

        $omzetQuery = (clone $query)->where('status_bayar', 'lunas');
        if ($range == '7') {
            $omzetQuery->where('created_at', '>=', now()->subDays(7));
        } elseif ($range == '30') {
            $omzetQuery->where('created_at', '>=', now()->subDays(30));
        }

        $balance = $omzetQuery->sum('total_bayar');
        $totalPendapatan = $balance;
        $unpaidOrders = (clone $query)->where('status_bayar', 'belum_bayar')->sum('total_bayar');

        $totalTransaksi = (clone $query)->count();
        $spendingCount = $totalTransaksi;
        $pendingCount = (clone $query)->where('status', 'antrean')->count();
        $inProgressCount = (clone $query)->whereIn('status', ['dicuci', 'disetrika'])->count();
        $onProgressCount = $inProgressCount;
        $prosesCount = (clone $query)->whereIn('status', ['antrean', 'dicuci', 'disetrika'])->count();
        $selesaiCount = (clone $query)->where('status', 'selesai')->count();
        $completedCount = $selesaiCount;
        $finishedCount = $selesaiCount;

        $totalCustomer = Pelanggan::count();
        $returningCustomersCount = Pelanggan::has('transaksi', '>', 1)->count();
        $newCustomersCount = Pelanggan::has('transaksi', '<=', 1)->count();
        $chartPercentage = $totalCustomer > 0 ? round(($returningCustomersCount / $totalCustomer) * 100) : 0;

        $transaksiTerbaru = (clone $query)->take(5)->get();
        $supplies = Supply::latest()->get();
        $suppliesLimitCount = $supplies->filter(fn ($s) => $s->stok <= 5)->count();

        $activityLogs = collect();

if (strtolower(auth()->user()->role) === 'owner') {
    $logModule = request()->input('log_module');
    $logFrom = request()->input('log_from');
    $logTo = request()->input('log_to');

    if ($logFrom && $logTo && $logFrom > $logTo) {
        [$logFrom, $logTo] = [$logTo, $logFrom];
    }

    $activityLogs = ActivityLog::with('user')
        ->when($logModule, fn ($query) => $query->where('module', $logModule))
        ->when($logFrom, fn ($query) => $query->whereDate('created_at', '>=', $logFrom))
        ->when($logTo, fn ($query) => $query->whereDate('created_at', '<=', $logTo))
        ->latest()
        ->take(50)
        ->get();
}

        return view('dashboard', compact(
            'transaksiTerbaru',
            'totalTransaksi',
            'spendingCount',
            'balance',
            'totalPendapatan',
            'unpaidOrders',
            'pendingCount',
            'inProgressCount',
            'onProgressCount',
            'prosesCount',
            'selesaiCount',
            'completedCount',
            'finishedCount',
            'totalCustomer',
            'returningCustomersCount',
            'newCustomersCount',
            'chartPercentage',
            'supplies',
            'suppliesLimitCount',
            'range',
            'activityLogs'
        ));
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Transaksi::with(['pelanggan', 'layanan'])->latest();

        if ($user->role == 'pelanggan') {
            $query->whereHas('pelanggan', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('no_hp', $user->no_hp ?? '')
                    ->orWhere('nama', $user->name ?? '');
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->paginate(10);

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::latest()->get();
        $layanan = Layanan::all();

        return view('transaksi.create', compact('pelanggan', 'layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'layanan_id' => 'required',
            'berat_kg' => 'required|numeric|min:0.1',
        ]);

        $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);
        $layanan = Layanan::findOrFail($request->layanan_id);

        $totalBayar = $request->berat_kg * $layanan->harga_per_kg;
        $kodeTrx = 'TRX-'.date('Ymd').'-'.strtoupper(substr(uniqid(), -5));

        $tglEstimasi = now();
        if (str_contains(strtolower($layanan->nama_layanan), 'express')) {
            $tglEstimasi->addDay();
        } else {
            $tglEstimasi->addDays(2);
        }

        $transaksi = Transaksi::create([
            'kode_transaksi' => $kodeTrx,
            'pelanggan_id' => $pelanggan->id,
            'layanan_id' => $layanan->id,
            'user_id' => auth()->id(),
            'berat_kg' => $request->berat_kg,
            'total_bayar' => $totalBayar,
            'status' => 'antrean',
            'status_bayar' => 'belum_bayar',
            'catatan' => $request->catatan ?? '-',
            'tgl_estimasi_selesai' => $tglEstimasi,
        ]);

        $namaPelanggan = $transaksi->pelanggan?->nama ?? 'Pelanggan';

        ActivityLog::record(
            'tambah',
            'Orders',
            "Menambahkan transaksi baru {$transaksi->kode_transaksi} untuk {$namaPelanggan}"
        );

        return redirect()->route('transaksi.show', $transaksi->id)
            ->with('success', "Transaksi #{$transaksi->kode_transaksi} berhasil dibuat!");
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan'])->findOrFail($id);
        $user = auth()->user();

        if ($user->role == 'pelanggan') {
            $pelanggan = $transaksi->pelanggan;
            $isOwner = (
                $transaksi->pelanggan_id == $user->id ||
                ($pelanggan && isset($pelanggan->user_id) && $pelanggan->user_id == $user->id) ||
                ($pelanggan && isset($pelanggan->no_hp) && $pelanggan->no_hp == ($user->no_hp ?? '')) ||
                ($pelanggan && isset($pelanggan->nama) && strtolower($pelanggan->nama) == strtolower($user->name))
            );

            if (! $isOwner) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }

        return view('transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, $id)
{
    $transaksi = Transaksi::findOrFail($id);
    $statusLama = $transaksi->status;
    $statusBayarLama = $transaksi->status_bayar;
    $kode = $transaksi->kode_transaksi ?? $transaksi->kode_order ?? ('#' . $transaksi->id);

    $transaksi->update($request->only(['status', 'status_bayar']));

    if ($statusLama !== $transaksi->status) {
        ActivityLog::record(
            'status',
            'Orders',
            "Mengubah status {$kode} dari {$statusLama} menjadi {$transaksi->status}"
        );
    }

    if ($statusBayarLama !== $transaksi->status_bayar) {
        ActivityLog::record(
            'pembayaran',
            'Pembayaran',
            "Mengubah status bayar {$kode} dari {$statusBayarLama} menjadi {$transaksi->status_bayar}"
        );
    }

    return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui!');
}

    public function bayarQris($id)
{
    $transaksi = Transaksi::findOrFail($id);
    $statusBayarLama = $transaksi->status_bayar;
    $kode = $transaksi->kode_transaksi ?? $transaksi->kode_order ?? ('#' . $transaksi->id);

    $transaksi->update(['status_bayar' => 'lunas']);

    if ($statusBayarLama !== 'lunas') {
        ActivityLog::record(
            'pembayaran',
            'Pembayaran',
            "Mengonfirmasi pembayaran QRIS {$kode} menjadi lunas"
        );
    }

    return redirect()->back()->with('success', 'Pembayaran QRIS Berhasil!');
}

    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])->findOrFail($id);

        return view('transaksi.cetak', compact('transaksi'));
    }

    public function destroy($id)
{
    $userRole = strtolower(auth()->user()->role);
        if (! in_array($userRole, ['owner', 'karyawan'])) {
            abort(403, 'Akses Ditolak.');
        }

        $transaksi = Transaksi::findOrFail($id);
        $kode = $transaksi->kode_transaksi ?? ('#' . $transaksi->id);

        $transaksi->delete();

        ActivityLog::record(
            'hapus',
            'Orders',
            "Menghapus transaksi {$kode}"
        );

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
}
}
