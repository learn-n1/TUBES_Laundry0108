<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Laporan Keuangan</h1>
            <p class="text-xs text-gray-400 mt-1">Ringkasan pendapatan, piutang, dan riwayat transaksi per periode</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('laporan.exportExcel', ['start_date' => $startDate ?? request('start_date'), 'end_date' => $endDate ?? request('end_date')]) }}" class="btn-motion px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl text-xs flex items-center gap-2 shadow-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Ekspor Excel (.csv)</span>
            </a>

            <a href="{{ route('laporan.cetakPdf', ['start_date' => $startDate ?? request('start_date'), 'end_date' => $endDate ?? request('end_date')]) }}" target="_blank" class="btn-motion px-4 py-2.5 bg-navy hover:bg-slate-800 text-white font-extrabold rounded-2xl text-xs flex items-center gap-2 shadow-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak PDF</span>
            </a>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 mb-6 animate-card-entry">
        <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label for="start_date" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tanggal Sampai</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
            </div>
            <div>
                <button type="submit" class="btn-motion w-full py-2.5 bg-navy text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                    Filter Laporan Periode
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="bg-navy text-white p-5 rounded-3xl shadow-sm animate-card-entry">
            <div class="text-[11px] text-lavender font-semibold uppercase tracking-wider mb-1.5">Total Pendapatan</div>
            <div class="text-2xl lg:text-3xl font-extrabold">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-300 mt-1.5">Periode {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</div>
        </div>

        <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 animate-card-entry">
            <div class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Belum Lunas</div>
            <div class="text-2xl lg:text-3xl font-extrabold text-rose-600">Rp{{ number_format($totalPiutang, 0, ',', '.') }}</div>
            <div class="text-[11px] text-gray-400 mt-1.5">Tagihan transaksi berjalan</div>
        </div>

        <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 animate-card-entry">
            <div class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Total Transaksi</div>
            <div class="text-2xl lg:text-3xl font-extrabold text-navy">{{ $totalOrder }} Pesanan</div>
            <div class="text-[11px] text-gray-400 mt-1.5">Seluruh pesanan dalam periode ini</div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden animate-card-entry">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-navy">Rincian Transaksi Masuk</h2>
        </div>
        <div class="overflow-x-auto custom-scrollbar" data-lenis-prevent>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-offwhite border-b border-gray-100 text-[10px] uppercase tracking-wider text-gray-400 font-bold">
                        <th class="py-3 px-3.5 whitespace-nowrap">TANGGAL</th>
                        <th class="py-3 px-3.5 whitespace-nowrap">KODE</th>
                        <th class="py-3 px-3.5">PELANGGAN</th>
                        <th class="py-3 px-3.5">LAYANAN</th>
                        <th class="py-3 px-3.5">KASIR</th>
                        <th class="py-3 px-3 whitespace-nowrap">BAYAR</th>
                        <th class="py-3 px-3.5 text-right whitespace-nowrap">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                    @forelse($transaksi as $t)
                        <tr class="hover:bg-offwhite/50 transition">
                            <td class="py-3 px-3.5 text-gray-500 whitespace-nowrap">{{ $t->created_at->format('d/m/y H:i') }}</td>
                            <td class="py-3 px-3.5 font-bold text-navy whitespace-nowrap">#{{ substr($t->kode_transaksi, -5) }}</td>
                            <td class="py-3 px-3.5 font-semibold leading-tight">{{ $t->pelanggan->nama }}</td>
                            <td class="py-3 px-3.5 leading-tight">{{ $t->layanan->nama_layanan }} <span class="text-gray-400 whitespace-nowrap">({{ $t->berat_kg }} kg)</span></td>
                            <td class="py-3 px-3.5 text-gray-500 leading-tight">{{ $t->user->name }}</td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <span class="inline-block px-2 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $t->status_bayar == 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ strtoupper(str_replace('_', ' ', $t->status_bayar)) }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-right font-extrabold text-navy whitespace-nowrap">Rp{{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400 text-xs">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>