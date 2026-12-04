<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $guarded = [];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'kode_transaksi',
        'pelanggan_id',
        'layanan_id',
        'user_id',
        'berat_kg',
        'total_bayar',
        'status',
        'status_bayar',
        'catatan',
        'tgl_estimasi_selesai',
    ];

    protected $casts = [
        'tgl_estimasi_selesai' => 'date',
    ];
}
