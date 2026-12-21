<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pelanggan = Pelanggan::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('pelanggan.index', compact('pelanggan', 'search'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama'   => 'required|string|max:255',
        'email'  => 'required|string|email|max:255|unique:users,email',
        'no_hp'  => 'required|numeric|digits_between:10,14',
        'alamat' => 'required|string',
    ]);

    DB::transaction(function () use ($request) {
        $username = Str::before($request->email, '@');

        $user = User::create([
            'name'     => $request->nama,
            'username' => $username,
            'email'    => $request->email,
            'password' => Hash::make('password'),
            'role'     => 'pelanggan',
        ]);

        Pelanggan::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'no_hp'   => $request->no_hp,
            'alamat'  => $request->alamat,
        ]);
    });

    ActivityLog::record(
    'tambah',
    'Customers',
    "Mendaftarkan pelanggan baru: {$request->nama}"
);

    return redirect()->route('pelanggan.index')
        ->with('success', 'Pelanggan berhasil ditambahkan. Akun login dibuat otomatis (Password: password).');
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'no_hp'  => 'required|numeric|digits_between:10,14',
            'alamat' => 'required|string',
        ], [
            'no_hp.numeric'        => 'Nomor HP wajib berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 hingga 14 digit.',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());

        return redirect()->back()->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    $adaTransaksi = Transaksi::where('pelanggan_id', $id)->exists();

    $namaPelanggan = $pelanggan->nama;
$pelanggan->delete();

ActivityLog::record(
    'hapus',
    'Customers',
    "Menghapus data pelanggan: {$namaPelanggan}"
);

    if ($adaTransaksi) {
        return redirect()->route('pelanggan.index')
            ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi! Hapus pesanan terkait jika ingin membatalkan transaksi.');
    }

    $pelanggan->delete();

    return redirect()->route('pelanggan.index')
        ->with('success', 'Data pelanggan berhasil dihapus.');
}
}
