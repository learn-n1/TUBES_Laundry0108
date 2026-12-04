<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplies', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->integer('stok');
            $table->string('satuan')->default('pcs'); // pcs, ml, kg
            $table->integer('stok_minimal')->default(5); // Angka pemicu peringatan ⚠
            $table->integer('stok_maksimal')->default(50); // Untuk perhitungan bar persen (%)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplies');
    }
};
