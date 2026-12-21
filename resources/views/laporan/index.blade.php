<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Laporan Keuangan</h1>
            <p class="text-xs text-gray-400 mt-1">Ringkasan pendapatan, piutang, dan riwayat transaksi per periode</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('laporan.exportExcel', ['start_date' => $startDate ?? request('start_date'), 'end_date' => $endDate ?? request('end_date')]) }}" class="btn-motion px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl text-xs flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Ekspor Excel (.csv)</span>
            </a>

            <a href="{{ route('laporan.cetakPdf', ['start_date' => $startDate ?? request('start_date'), 'end_date' => $endDate ?? request('end_date')]) }}" target="_blank" class="btn-motion px-4 py-3 bg-navy hover:bg-slate-800 text-white font-extrabold rounded-2xl text-xs flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak PDF</span>
            </a>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mb-8 animate-card-entry">
        <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label for="start_date" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tanggal Sampai</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
            </div>
            <div>
                <button type="submit" class="btn-motion w-full py-3 bg-navy text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                    Filter Laporan Periode
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-navy text-white p-6 rounded-3xl shadow-sm animate-card-entry">
            <div class="text-xs text-lavender font-semibold uppercase tracking-wider mb-2">Total Pendapatan</div>
            <div class="text-3xl font-extrabold">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-300 mt-2">Periode {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 animate-card-entry">
            <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-2">Belum Lunas</div>
            <div class="text-3xl font-extrabold text-rose-600">Rp{{ number_format($totalPiutang, 0, ',', '.') }}</div>
            <div class="text-[11px] text-gray-400 mt-2">Tagihan transaksi berjalan</div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 animate-card-entry">
            <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-2">Total Transaksi</div>
            <div class="text-3xl font-extrabold text-navy">{{ $totalOrder }} Pesanan</div>
            <div class="text-[11px] text-gray-400 mt-2">Seluruh pesanan dalam periode ini</div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden animate-card-entry">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-navy">Rincian Transaksi Masuk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-offwhite border-b border-gray-100 text-[11px] uppercase tracking-wider text-gray-400 font-bold">
                        <th class="py-4 px-6">TANGGAL</th>
                        <th class="py-4 px-6">KODE PESANAN</th>
                        <th class="py-4 px-6">PELANGGAN</th>
                        <th class="py-4 px-6">LAYANAN</th>
                        <th class="py-4 px-6">KASIR</th>
                        <th class="py-4 px-6">STATUS BAYAR</th>
                        <th class="py-4 px-6 text-right">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                    @forelse($transaksi as $t)
                        <tr class="hover:bg-offwhite/50 transition">
                            <td class="py-4 px-6 text-gray-500">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-4 px-6 font-bold text-navy">#{{ substr($t->kode_transaksi, -8) }}</td>
                            <td class="py-4 px-6 font-semibold">{{ $t->pelanggan->nama }}</td>
                            <td class="py-4 px-6">{{ $t->layanan->nama_layanan }} ({{ $t->berat_kg }} kg)</td>
                            <td class="py-4 px-6 text-gray-500">{{ $t->user->name }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $t->status_bayar == 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ strtoupper(str_replace('_', ' ', $t->status_bayar)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right font-extrabold text-navy">Rp{{ number_format($t->total_bayar, 0, ',', '.') }}</td>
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