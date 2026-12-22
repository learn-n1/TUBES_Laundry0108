<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pelanggan = Pelanggan::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggan', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'no_hp' => 'required|numeric|digits_between:10,14',
            'alamat' => 'required|string',
        ], [
            'no_hp.numeric' => 'Nomor HP wajib berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 hingga 14 digit.',
        ]);

        DB::transaction(function () use ($validated) {
            $baseUsername = Str::before($validated['email'], '@');
            if ($baseUsername === '') {
                $baseUsername = 'pelanggan';
            }

            $username = $baseUsername;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            $user = User::create([
                'name' => $validated['nama'],
                'username' => $username,
                'email' => $validated['email'],
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
            ]);

            Pelanggan::create([
                'user_id' => $user->id,
                'nama' => $validated['nama'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
            ]);

            ActivityLog::record(
                'tambah',
                'Customers',
                "Mendaftarkan pelanggan baru: {$validated['nama']}"
            );
        });

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan. Akun login dibuat otomatis (Password: password).');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|numeric|digits_between:10,14',
            'alamat' => 'required|string',
        ], [
            'no_hp.numeric' => 'Nomor HP wajib berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 hingga 14 digit.',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validated);

        return redirect()->back()->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        if (Transaksi::where('pelanggan_id', $pelanggan->id)->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi! Hapus pesanan terkait jika ingin membatalkan transaksi.');
        }

        $namaPelanggan = $pelanggan->nama;

        try {
            DB::transaction(function () use ($pelanggan, $namaPelanggan) {
                $pelanggan->delete();

                ActivityLog::record(
                    'hapus',
                    'Customers',
                    "Menghapus data pelanggan: {$namaPelanggan}"
                );
            });
        } catch (QueryException $e) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena masih terhubung dengan data transaksi.');
        }

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}