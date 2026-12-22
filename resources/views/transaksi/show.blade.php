@extends('layouts.app')

@section('content')
@php
    $noHp = preg_replace('/[^0-9]/', '', $transaksi->pelanggan?->no_hp ?? '');
    if (str_starts_with($noHp, '0')) {
        $noHp = '62' . substr($noHp, 1);
    }

    $statusBayarClean = strtoupper(str_replace('_', ' ', $transaksi->status_bayar));
    $statusCucianClean = strtoupper(str_replace('_', ' ', $transaksi->status));

    $catatanText = ($transaksi->catatan && $transaksi->catatan !== '-')
        ? "\n *Catatan:* " . $transaksi->catatan
        : "";

    $estimasiFormatted = $transaksi->tgl_estimasi_selesai
        ? \Carbon\Carbon::parse($transaksi->tgl_estimasi_selesai)->locale('id')->translatedFormat('d M Y')
        : '-';
    $namaAplikasi = config('app.name', 'Laundry Shazam');
    $namaPelanggan = $transaksi->pelanggan?->nama ?? 'Pelanggan';
    $namaLayanan = $transaksi->layanan?->nama_layanan ?? '-';
    $hargaPerKg = $transaksi->layanan?->harga_per_kg ?? 0;

    $pesanWa = "Halo *" . $namaPelanggan . "*,\n\n"
             . "Berikut rincian struk pesanan laundry Anda di *" . $namaAplikasi . "*:\n\n"
             . " *Kode Pesanan:* #" . $transaksi->kode_transaksi . "\n"
             . " *Layanan:* " . $namaLayanan . "\n"
             . " *Berat:* " . $transaksi->berat_kg . " kg\n"
             . " *Total Tagihan:* Rp" . number_format($transaksi->total_bayar, 0, ',', '.') . "\n"
             . " *Status Pembayaran:* " . $statusBayarClean . "\n"
             . " *Status Cucian:* " . $statusCucianClean . "\n"
             . " *Estimasi Selesai:* " . $estimasiFormatted . $catatanText . "\n\n"
             . "Terima kasih telah mempercayakan laundry Anda kepada kami!";

    $urlWa = "https://wa.me/" . $noHp . "?text=" . rawurlencode($pesanWa);
    $role = strtolower(auth()->user()->role);
@endphp

<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-6 border-b border-gray-100 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-navy">Detail Pesanan #{{ $transaksi->kode_transaksi }}</h2>
                        <p class="text-xs text-gray-400 mt-1">Dibuat pada {{ $transaksi->created_at->locale('id')->translatedFormat('d M Y H:i') }} WIB</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full uppercase whitespace-nowrap
                            @if($transaksi->status == 'antrean') bg-rose-50 text-rose-600
                            @elseif($transaksi->status == 'selesai') bg-emerald-50 text-emerald-600
                            @else bg-amber-50 text-amber-700 @endif">
                            {{ str_replace('_', ' ', $transaksi->status) }}
                        </span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full uppercase whitespace-nowrap
                            {{ $transaksi->status_bayar == 'lunas' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                            {{ str_replace('_', ' ', $transaksi->status_bayar) }}
                        </span>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-bold text-gray-700 mb-3">Informasi Pelanggan</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-gray-400 block">Nama Pelanggan:</span>
                            <span class="font-semibold text-navy">{{ $transaksi->pelanggan?->nama ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Nomor Telepon/HP:</span>
                            <span class="font-semibold text-navy">{{ $transaksi->pelanggan?->no_hp ?? '-' }}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-xs text-gray-400 block">Alamat:</span>
                            <span class="font-semibold text-navy">{{ $transaksi->pelanggan?->alamat ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-700 mb-4">Detail Cucian &amp; Pembayaran</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                        <div>
                            <span class="text-xs text-gray-400 block">Paket Layanan:</span>
                            <span class="font-semibold text-navy">{{ $namaLayanan }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Harga per Kg:</span>
                            <span class="font-semibold text-navy">Rp{{ number_format($hargaPerKg, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Berat Cucian:</span>
                            <span class="font-semibold text-navy">{{ $transaksi->berat_kg }} kg</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Estimasi Selesai:</span>
                            <span class="font-semibold text-indigo-600">{{ $estimasiFormatted }}</span>
                        </div>
                    </div>

                    @if($transaksi->catatan && $transaksi->catatan !== '-')
                        <div class="mb-6">
                            <span class="text-xs text-gray-400 block mb-1">Catatan Tambahan:</span>
                            <div class="p-4 bg-slate-50 rounded-2xl text-xs text-slate-600">
                                {{ $transaksi->catatan }}
                            </div>
                        </div>
                    @endif

                    <div class="bg-slate-900 text-white rounded-2xl p-6 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 uppercase tracking-wider block">Total Tagihan</span>
                            <span class="text-xs text-slate-400">{{ $transaksi->berat_kg }} kg x Rp{{ number_format($hargaPerKg, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-2xl font-bold">
                            Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @if($role === 'karyawan')
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <form action="{{ route('transaksi.update-status', $transaksi->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Perbarui Status Cucian</label>
                            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-navy focus:ring-2 focus:ring-navy">
                                <option value="antrean" {{ $transaksi->status == 'antrean' ? 'selected' : '' }}>Antrean / Baru</option>
                                <option value="dicuci" {{ $transaksi->status == 'dicuci' ? 'selected' : '' }}>Sedang Dicuci</option>
                                <option value="disetrika" {{ $transaksi->status == 'disetrika' ? 'selected' : '' }}>Sedang Disetrika</option>
                                <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Status Pembayaran</label>
                            <select name="status_bayar" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-navy focus:ring-2 focus:ring-navy">
                                <option value="belum_bayar" {{ $transaksi->status_bayar == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                <option value="lunas" {{ $transaksi->status_bayar == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 text-white font-medium py-3 rounded-xl text-xs hover:bg-slate-800 transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            @endif

            @if($role === 'pelanggan')
                @if($transaksi->status_bayar == 'belum_bayar')
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 text-center space-y-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Pembayaran Digital (QRIS)</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Pindai kode QR di bawah menggunakan m-Banking atau dompet digital</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-2xl flex flex-col items-center justify-center border border-slate-100">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode('QRIS-LAUNDRY-SHAZAM-' . $transaksi->kode_transaksi . '-RP' . $transaksi->total_bayar) }}"
                                 alt="Kode QRIS"
                                 class="w-44 h-44 rounded-xl shadow-sm border border-white">
                            <span class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mt-2">NMID: ID1020425001117</span>
                        </div>

                        <form action="{{ route('transaksi.bayar-qris', $transaksi->id) }}" method="POST" onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.classList.add('opacity-60');">
                            @csrf
                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl text-xs shadow-md transition flex items-center justify-center gap-2">
                                <span>💳 Simulasi Bayar QRIS</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-emerald-50 rounded-3xl p-6 border border-emerald-200 text-center">
                        <span class="text-2xl mb-1 block">✅</span>
                        <h3 class="text-sm font-bold text-emerald-800">Pembayaran Lunas</h3>
                        <p class="text-xs text-emerald-600 mt-1">Terima kasih, tagihan pesanan ini telah diselesaikan.</p>
                    </div>
                @endif
            @endif

            <div class="flex flex-wrap gap-2">
                @if(in_array($role, ['owner', 'karyawan']))
                    <a href="{{ route('transaksi.cetak', $transaksi->id) }}" target="_blank" class="flex-1 text-center bg-indigo-50 text-indigo-600 font-semibold py-3 rounded-xl text-xs hover:bg-indigo-100 transition">
                        Cetak Struk
                    </a>
                @endif

                @if($role === 'karyawan')
                    @if(!empty($noHp))
                        <a href="{{ $urlWa }}" target="_blank" class="flex-1 text-center bg-emerald-50 text-emerald-600 font-semibold py-3 rounded-xl text-xs hover:bg-emerald-100 transition flex items-center justify-center gap-1">
                            <span>Kirim WA</span>
                        </a>
                    @else
                        <button disabled class="flex-1 text-center bg-gray-100 text-gray-400 font-semibold py-3 rounded-xl text-xs cursor-not-allowed">
                            No. WA Kosong
                        </button>
                    @endif
                @endif

                <a href="{{ route('transaksi.index') }}" class="flex-1 text-center bg-slate-100 text-slate-600 font-semibold py-3 rounded-xl text-xs hover:bg-slate-200 transition">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection