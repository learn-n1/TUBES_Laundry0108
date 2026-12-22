<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Supply;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    private function applyPelangganScope($query, $user): void
    {
        $hasUserId = Schema::hasColumn((new Pelanggan())->getTable(), 'user_id');

        $query->whereHas('pelanggan', function ($q) use ($user, $hasUserId) {
            $q->where(function ($sub) use ($user, $hasUserId) {
                $conditions = [];

                if ($hasUserId) {
                    $conditions[] = ['user_id', $user->id];
                }

                if (filled($user->no_hp ?? null)) {
                    $conditions[] = ['no_hp', $user->no_hp];
                }

                if (filled($user->name ?? null)) {
                    $conditions[] = ['nama', $user->name];
                }

                if (empty($conditions)) {
                    $sub->whereRaw('1 = 0');

                    return;
                }

                foreach ($conditions as $index => [$column, $value]) {
                    if ($index === 0) {
                        $sub->where($column, $value);
                    } else {
                        $sub->orWhere($column, $value);
                    }
                }
            });
        });
    }

    private function isPelangganOwner(Transaksi $transaksi, $user): bool
    {
        $pelanggan = $transaksi->pelanggan;

        if (! $pelanggan) {
            return false;
        }

        if (isset($pelanggan->user_id) && (int) $pelanggan->user_id === (int) $user->id) {
            return true;
        }

        if (filled($user->no_hp ?? null) && filled($pelanggan->no_hp ?? null) && $pelanggan->no_hp === $user->no_hp) {
            return true;
        }

        if (filled($user->name ?? null) && filled($pelanggan->nama ?? null) && strtolower(trim($pelanggan->nama)) === strtolower(trim($user->name))) {
            return true;
        }

        return false;
    }

    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $role = strtolower($user->role);
        $range = $request->input('range', '7');

        $query = Transaksi::with(['pelanggan', 'layanan'])->latest();

        if ($role === 'pelanggan') {
            $this->applyPelangganScope($query, $user);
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

        if ($role === 'owner') {
            $logModule = $request->input('log_module');
            $logFrom = $request->input('log_from');
            $logTo = $request->input('log_to');

            if ($logFrom && $logTo && $logFrom > $logTo) {
                [$logFrom, $logTo] = [$logTo, $logFrom];
            }

            $activityLogs = ActivityLog::with('user')
                ->when($logModule, fn ($logQuery) => $logQuery->where('module', $logModule))
                ->when($logFrom, fn ($logQuery) => $logQuery->whereDate('created_at', '>=', $logFrom))
                ->when($logTo, fn ($logQuery) => $logQuery->whereDate('created_at', '<=', $logTo))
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
        $role = strtolower($user->role);
        $query = Transaksi::with(['pelanggan', 'layanan'])->latest();

        if ($role === 'pelanggan') {
            $this->applyPelangganScope($query, $user);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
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

        $transaksi = $query->paginate(10)->withQueryString();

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
        $validated = $request->validate([
            'pelanggan_id' => 'required',
            'layanan_id' => 'required',
            'berat_kg' => 'required|numeric|min:0.1',
            'catatan' => 'nullable|string|max:500',
        ]);

        $pelanggan = Pelanggan::findOrFail($validated['pelanggan_id']);
        $layanan = Layanan::findOrFail($validated['layanan_id']);

        $beratKg = (float) $validated['berat_kg'];
        $totalBayar = round($beratKg * $layanan->harga_per_kg);

        do {
            $kodeTrx = 'TRX-'.date('Ymd').'-'.strtoupper(Str::random(5));
        } while (Transaksi::where('kode_transaksi', $kodeTrx)->exists());

        $tglEstimasi = now();
        if (! empty($layanan->estimasi_hari) && (int) $layanan->estimasi_hari > 0) {
            $tglEstimasi->addDays((int) $layanan->estimasi_hari);
        } elseif (str_contains(strtolower($layanan->nama_layanan), 'express')) {
            $tglEstimasi->addDay();
        } else {
            $tglEstimasi->addDays(2);
        }

        $transaksi = DB::transaction(function () use ($kodeTrx, $pelanggan, $layanan, $beratKg, $totalBayar, $tglEstimasi, $validated) {
            $created = Transaksi::create([
                'kode_transaksi' => $kodeTrx,
                'pelanggan_id' => $pelanggan->id,
                'layanan_id' => $layanan->id,
                'user_id' => auth()->id(),
                'berat_kg' => $beratKg,
                'total_bayar' => $totalBayar,
                'status' => 'antrean',
                'status_bayar' => 'belum_bayar',
                'catatan' => filled($validated['catatan'] ?? null) ? $validated['catatan'] : '-',
                'tgl_estimasi_selesai' => $tglEstimasi,
            ]);

            $namaPelanggan = $pelanggan->nama ?? 'Pelanggan';

            ActivityLog::record(
                'tambah',
                'Orders',
                "Menambahkan transaksi baru {$created->kode_transaksi} untuk {$namaPelanggan}"
            );

            return $created;
        });

        return redirect()->route('transaksi.show', $transaksi->id)
            ->with('success', "Transaksi #{$transaksi->kode_transaksi} berhasil dibuat!");
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])->findOrFail($id);
        $user = auth()->user();

        if (strtolower($user->role) === 'pelanggan' && ! $this->isPelangganOwner($transaksi, $user)) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        return view('transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (strtolower(auth()->user()->role) !== 'karyawan') {
            abort(403, 'Akses Ditolak.');
        }

        $validated = $request->validate([
            'status' => 'sometimes|required|in:antrean,dicuci,disetrika,selesai',
            'status_bayar' => 'sometimes|required|in:belum_bayar,lunas',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $statusLama = $transaksi->status;
        $statusBayarLama = $transaksi->status_bayar;
        $kode = $transaksi->kode_transaksi ?? ('#'.$transaksi->id);

        if (! empty($validated)) {
            DB::transaction(function () use ($transaksi, $validated, $statusLama, $statusBayarLama, $kode) {
                $transaksi->update($validated);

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
            });
        }

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui!');
    }

    public function bayarQris($id)
    {
        $transaksi = Transaksi::with('pelanggan')->findOrFail($id);
        $user = auth()->user();

        if (strtolower($user->role) === 'pelanggan' && ! $this->isPelangganOwner($transaksi, $user)) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $statusBayarLama = $transaksi->status_bayar;
        $kode = $transaksi->kode_transaksi ?? ('#'.$transaksi->id);

        if ($statusBayarLama !== 'lunas') {
            DB::transaction(function () use ($transaksi, $kode) {
                $transaksi->update(['status_bayar' => 'lunas']);

                ActivityLog::record(
                    'pembayaran',
                    'Pembayaran',
                    "Mengonfirmasi pembayaran QRIS {$kode} menjadi lunas"
                );
            });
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
        $kode = $transaksi->kode_transaksi ?? ('#'.$transaksi->id);

        DB::transaction(function () use ($transaksi, $kode) {
            $transaksi->delete();

            ActivityLog::record(
                'hapus',
                'Orders',
                "Menghapus transaksi {$kode}"
            );
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}