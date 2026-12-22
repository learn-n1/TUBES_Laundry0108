<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::latest()->paginate(10);

        return view('layanan.index', compact('layanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:1',
        ]);

        Layanan::create($validated);

        return redirect()->back()->with('success', 'Paket layanan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:1',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update($validated);

        return redirect()->back()->with('success', 'Paket layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);

        if (Transaksi::where('layanan_id', $layanan->id)->exists()) {
            return redirect()->route('layanan.index')
                ->with('error', 'Paket layanan tidak dapat dihapus karena sedang digunakan pada riwayat transaksi! Hapus pesanan terkait terlebih dahulu jika ingin menghapus paket ini.');
        }

        try {
            $layanan->delete();
        } catch (QueryException $e) {
            return redirect()->route('layanan.index')
                ->with('error', 'Paket layanan tidak dapat dihapus karena masih terhubung dengan data transaksi.');
        }

        return redirect()->route('layanan.index')
            ->with('success', 'Paket layanan berhasil dihapus!');
    }
}