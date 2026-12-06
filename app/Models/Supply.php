<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_bahan',
        'stok',
        'satuan',
        'min_stok',
    ];

    protected $table = 'supplies';

    protected $guarded = [];

    public function getNamaTampilAttribute()
    {
        return $this->attributes['nama_bahan']
            ?? $this->attributes['nama']
            ?? $this->attributes['nama_barang']
            ?? $this->attributes['nama_item']
            ?? $this->attributes['name']
            ?? ('Bahan Pasokan #'.$this->id);
    }
}
