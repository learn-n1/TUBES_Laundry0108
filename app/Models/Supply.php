<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    use HasFactory;

    protected $table = 'supplies';

    protected $fillable = [
        'nama_barang',
        'stok',
        'satuan',
        'stok_minimal',
        'stok_maksimal',
    ];

    public function getNamaTampilAttribute()
    {
        return $this->attributes['nama_barang']
            ?? ('Bahan Pasokan #'.$this->id);
    }
}