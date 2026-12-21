<?php

namespace App\Http\Controllers;

use App\Models\Supply;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SupplyController extends Controller
{
    private function authorizeRead()
    {
        if (! in_array(auth()->user()->role, ['owner', 'karyawan'])) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin melihat stok bahan.');
        }
    }

    private function authorizeWrite()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Akses Ditolak: Hanya Owner yang dapat mengelola stok bahan.');
        }
    }

    public function index()
    {
        $this->authorizeRead();

        $supplies = Supply::latest()->get();

        return view('supplies.index', compact('supplies'));
    }

    public function store(Request $request)
    {
        $this->authorizeWrite();

        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric',
            'satuan' => 'required|string|max:50',
        ]);

        Supply::create([
            'nama_bahan' => $request->nama_bahan,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
        ]);

        return redirect()->back()->with('success', 'Bahan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
{
    $userRole = strtolower(auth()->user()->role);
    if (!in_array($userRole, ['owner', 'karyawan', 'admin'])) {
        abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses.');
    }

    $stokBaru = $request->input('stok') ?? $request->input('jumlah');
$supply = Supply::findOrFail($id);
$stokLama = $supply->stok;
$namaBarang = $supply->nama_barang ?? 'Bahan';

$supply->stok = $stokBaru;
$supply->save();

if ($stokLama != $stokBaru) {
    ActivityLog::record(
        'stok',
        'Supplies',
        "Memperbarui stok {$namaBarang} dari {$stokLama} menjadi {$stokBaru}"
    );
}
    $supply->save();

    return redirect()->route('supplies.index')
        ->with('success', 'Stok bahan berhasil diperbarui!');
}

    public function destroy($id)
    {
        $this->authorizeWrite();

        $supply = Supply::findOrFail($id);
        $supply->delete();

        return redirect()->back()->with('success', 'Bahan berhasil dihapus');
    }
}
