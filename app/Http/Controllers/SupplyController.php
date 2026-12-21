<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Supply;
use Illuminate\Http\Request;

class SupplyController extends Controller
{
    private function authorizeRead()
    {
        if (! in_array(strtolower(auth()->user()->role), ['owner', 'karyawan'])) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin melihat stok bahan.');
        }
    }

    private function authorizeWrite()
    {
        if (strtolower(auth()->user()->role) !== 'owner') {
            abort(403, 'Akses Ditolak: Hanya Pemilik yang dapat mengelola stok bahan.');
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
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|in:pcs,ml,kg,liter,gram',
        ]);

        Supply::create([
            'nama_barang' => $request->nama_bahan,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
        ]);

        return redirect()->back()->with('success', 'Bahan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $userRole = strtolower(auth()->user()->role);
        if (! in_array($userRole, ['owner', 'karyawan', 'admin'])) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses.');
        }

        $request->merge([
            'stok' => $request->input('stok') ?? $request->input('jumlah'),
        ]);

        $validated = $request->validate([
            'stok' => 'required|integer|min:0',
        ]);

        $supply = Supply::findOrFail($id);
        $stokLama = $supply->stok;
        $stokBaru = (int) $validated['stok'];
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