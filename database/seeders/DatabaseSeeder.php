<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Supply;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Bapak Owner (Manager)',
            'username' => 'owner',
            'email' => 'owner@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        $karyawan = User::create([
            'name' => 'Raditya Akbar',
            'username' => 'karyawan',
            'email' => 'karyawan@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        User::create([
            'name' => 'Alisyahbana',
            'username' => 'alisyahbana',
            'email' => 'alisyahbana@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);

        $l1 = Layanan::create(['nama_layanan' => 'Cuci Komplit (Cuci + Setrika)', 'harga_per_kg' => 7000, 'estimasi_hari' => 2]);
        $l2 = Layanan::create(['nama_layanan' => 'Cuci Kering Saja', 'harga_per_kg' => 5000, 'estimasi_hari' => 1]);
        $l3 = Layanan::create(['nama_layanan' => 'Setrika Saja', 'harga_per_kg' => 4000, 'estimasi_hari' => 1]);

        $p1 = Pelanggan::create(['nama' => 'Alisyahbana', 'no_hp' => '081234567890', 'alamat' => 'Jl. Minangkabau No. 12, Jakarta']);
        $p2 = Pelanggan::create(['nama' => 'Syifa Nisa Amelia', 'no_hp' => '089876543210', 'alamat' => 'Kos Kebon Jeruk No. 5']);

        Supply::create(['nama_barang' => 'Softener', 'stok' => 10, 'satuan' => 'pcs', 'stok_minimal' => 5, 'stok_maksimal' => 20]);
        Supply::create(['nama_barang' => 'Detergent', 'stok' => 15, 'satuan' => 'pcs', 'stok_minimal' => 10, 'stok_maksimal' => 20]);
        Supply::create(['nama_barang' => 'Plastic wrap', 'stok' => 35, 'satuan' => 'ml', 'stok_minimal' => 30, 'stok_maksimal' => 50]);
        Supply::create(['nama_barang' => 'Plastic bag', 'stok' => 34, 'satuan' => 'pcs', 'stok_minimal' => 10, 'stok_maksimal' => 50]);
        Supply::create(['nama_barang' => 'Perfume', 'stok' => 19, 'satuan' => 'ml', 'stok_minimal' => 10, 'stok_maksimal' => 50]);

        Transaksi::create([
            'kode_transaksi' => 'TRX-20261126-WKLS',
            'pelanggan_id' => $p1->id,
            'layanan_id' => $l1->id,
            'user_id' => $karyawan->id,
            'berat_kg' => 10,
            'total_bayar' => 70000,
            'status' => 'disetrika',
            'status_bayar' => 'belum_bayar',
            'catatan' => 'Baju wangi ekstra',
        ]);

        Transaksi::create([
            'kode_transaksi' => 'TRX-20261126-9JBE',
            'pelanggan_id' => $p2->id,
            'layanan_id' => $l3->id,
            'user_id' => $karyawan->id,
            'berat_kg' => 11,
            'total_bayar' => 44000,
            'status' => 'antrean',
            'status_bayar' => 'belum_bayar',
            'catatan' => 'Setrika rapi',
        ]);
    }
}
