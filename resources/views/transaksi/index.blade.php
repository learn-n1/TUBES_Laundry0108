<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Daftar Pesanan</h1>
            <p class="text-xs text-gray-400 mt-1">Daftar transaksi laundry</p>
        </div>

        @if(auth()->user()->role == 'karyawan')
            <a href="{{ route('transaksi.create') }}" class="btn-motion px-5 py-2.5 bg-navy text-white rounded-2xl text-xs font-bold shadow-md shadow-navy/20 flex items-center justify-center gap-2 whitespace-nowrap">
                <span>+ Pesanan Baru</span>
            </a>
        @endif
    </div>

    <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 mb-6 animate-card-entry">
        <form action="{{ route('transaksi.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pesanan atau pelanggan..." class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
            </div>
            <div>
                <select name="status" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
                    <option value="">-- Semua Status Cucian --</option>
                    <option value="antrean" {{ request('status') == 'antrean' ? 'selected' : '' }}>Antrean</option>
                    <option value="dicuci" {{ request('status') == 'dicuci' ? 'selected' : '' }}>Sedang Dicuci</option>
                    <option value="disetrika" {{ request('status') == 'disetrika' ? 'selected' : '' }}>Sedang Disetrika</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full py-2 bg-navy text-white font-bold rounded-xl hover:bg-slate-800 transition text-xs shadow-sm whitespace-nowrap">
                    Filter Data
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden animate-card-entry">
        <div class="max-h-[420px] overflow-y-auto overflow-x-auto custom-scrollbar" data-lenis-prevent>
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-offwhite border-b border-gray-100 text-[10px] uppercase tracking-wider text-gray-400 font-bold z-10">
                    <tr>
                        <th class="py-3 px-3.5 whitespace-nowrap">KODE</th>
                        <th class="py-3 px-3.5 whitespace-nowrap">PELANGGAN</th>
                        <th class="py-3 px-3.5">LAYANAN</th>
                        <th class="py-3 px-3 whitespace-nowrap">BERAT</th>
                        <th class="py-3 px-3.5 whitespace-nowrap">TOTAL</th>
                        <th class="py-3 px-3 whitespace-nowrap">STATUS</th>
                        <th class="py-3 px-3 whitespace-nowrap">BAYAR</th>
                        <th class="py-3 px-3.5 text-center whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                    @forelse($transaksi as $index => $trx)
                        <tr class="hover:bg-offwhite/70 transition-all duration-200 group" style="animation: cardEntry 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; animation-delay: {{ $index * 0.04 }}s;">
                            <td class="py-3 px-3.5 whitespace-nowrap">
                                <div class="font-bold text-navy group-hover:text-indigo-600 transition-colors">#{{ substr($trx->kode_transaksi, -5) }}</div>
                                <div class="text-[10px] text-gray-400 font-normal">{{ $trx->created_at->format('d/m/y H:i') }}</div>
                            </td>
                            <td class="py-3 px-3.5">
                                <div class="font-bold text-navy leading-tight">{{ $trx->pelanggan->nama }}</div>
                                <div class="text-[10px] text-gray-400 font-normal">{{ $trx->pelanggan->no_hp }}</div>
                            </td>
                            <td class="py-3 px-3.5 leading-tight">{{ $trx->layanan->nama_layanan }}</td>
                            <td class="py-3 px-3 font-semibold whitespace-nowrap">{{ $trx->berat_kg }} kg</td>
                            <td class="py-3 px-3.5 font-extrabold text-navy whitespace-nowrap">Rp{{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold whitespace-nowrap
                                    @if($trx->status == 'antrean') bg-rose-100 text-rose-700
                                    @elseif($trx->status == 'selesai') bg-emerald-100 text-emerald-700
                                    @else bg-amber-100 text-amber-700 @endif">
                                    {{ strtoupper(str_replace('_', ' ', $trx->status)) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $trx->status_bayar == 'lunas' ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-rose-50 text-rose-600 border border-rose-200' }}">
                                    {{ strtoupper(str_replace('_', ' ', $trx->status_bayar)) }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('transaksi.show', $trx->id) }}" class="px-2.5 py-1.5 bg-slate-100 text-navy rounded-xl text-[11px] font-bold hover:bg-slate-200 transition whitespace-nowrap">
                                        {{ auth()->user()->role == 'karyawan' ? 'Ubah' : 'Detail' }}
                                    </a>

                                    @if(in_array(auth()->user()->role, ['owner', 'karyawan']))
                                        <a href="{{ route('transaksi.struk', $trx->id) }}" target="_blank" class="px-2.5 py-1.5 bg-blue-50 text-blue-600 rounded-xl text-[11px] font-bold hover:bg-blue-100 transition whitespace-nowrap">
                                            Struk
                                        </a>

                                        <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan dan menghapus pesanan #{{ substr($trx->kode_transaksi, -5) }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl text-[11px] font-bold transition whitespace-nowrap">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-gray-400 text-xs">Tidak ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transaksi->hasPages())
            <div class="p-3 border-t border-gray-100">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</x-app-layout>