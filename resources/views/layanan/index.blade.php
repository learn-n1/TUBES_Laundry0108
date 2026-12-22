<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Daftar Harga &amp; Layanan</h1>
            <p class="text-xs text-gray-400 mt-1">Daftar paket laundry dan tarif harga</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-semibold flex items-center justify-between animate-card-entry">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 font-bold">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold flex items-center justify-between animate-card-entry">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 font-bold">✕</button>
        </div>
    @endif

    <div class="grid grid-cols-1 {{ strtolower(auth()->user()->role) == 'owner' ? 'lg:grid-cols-3' : '' }} gap-6">
        @if(strtolower(auth()->user()->role) == 'owner')
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 h-fit animate-card-entry">
                <h2 class="text-base font-bold text-navy mb-4">Tambah Paket Layanan</h2>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold space-y-1">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('layanan.store') }}" method="POST" class="space-y-3.5" onsubmit="const btn = this.querySelector('button[type=submit]'); setTimeout(() => { btn.disabled = true; btn.innerHTML = 'Menyimpan...'; btn.classList.add('opacity-50'); }, 10);">
                    @csrf
                    <div>
                        <label for="nama_layanan" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Paket Layanan</label>
                        <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" placeholder="Contoh: Cuci Ekspres 1 Hari" class="w-full bg-offwhite border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    </div>

                    <div>
                        <label for="harga_per_kg" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Harga Per Kg (Rp)</label>
                        <input type="number" id="harga_per_kg" name="harga_per_kg" min="0" value="{{ old('harga_per_kg') }}" placeholder="7000" class="w-full bg-offwhite border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    </div>

                    <div>
                        <label for="estimasi_hari" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Estimasi Pengerjaan (Hari)</label>
                        <input type="number" id="estimasi_hari" name="estimasi_hari" value="{{ old('estimasi_hari', 1) }}" min="1" placeholder="2" class="w-full bg-offwhite border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    </div>

                    <button type="submit" class="btn-motion w-full py-2.5 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Simpan Paket Baru
                    </button>
                </form>
            </div>
        @endif

        <div class="{{ strtolower(auth()->user()->role) == 'owner' ? 'lg:col-span-2' : 'w-full' }} animate-card-entry">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto custom-scrollbar" data-lenis-prevent>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-offwhite border-b border-gray-100 text-[10px] uppercase tracking-wider text-gray-400 font-bold">
                                <th class="py-3 px-4">NAMA PAKET</th>
                                <th class="py-3 px-3.5 whitespace-nowrap">HARGA / KG</th>
                                <th class="py-3 px-3.5 whitespace-nowrap">ESTIMASI</th>
                                @if(strtolower(auth()->user()->role) == 'owner')
                                    <th class="py-3 px-3.5 text-center whitespace-nowrap">AKSI</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                            @forelse($layanan as $l)
                                <tr class="hover:bg-offwhite/50 transition">
                                    <td class="py-3 px-4 font-bold text-navy leading-tight">{{ $l->nama_layanan }}</td>
                                    <td class="py-3 px-3.5 font-extrabold text-emerald-600 whitespace-nowrap">Rp{{ number_format($l->harga_per_kg, 0, ',', '.') }}</td>
                                    <td class="py-3 px-3.5 font-semibold text-gray-500 whitespace-nowrap">{{ $l->estimasi_hari }} Hari</td>

                                    @if(strtolower(auth()->user()->role) == 'owner')
                                        <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                            <form action="{{ route('layanan.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket harga ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl text-[11px] font-bold transition whitespace-nowrap">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ strtolower(auth()->user()->role) == 'owner' ? 4 : 3 }}" class="py-8 text-center text-gray-400 text-xs">Belum ada daftar harga layanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($layanan->hasPages())
                    <div class="p-3 border-t border-gray-100">
                        {{ $layanan->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>