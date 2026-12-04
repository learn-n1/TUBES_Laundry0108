<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Pricelist / Layanan</h1>
            <p class="text-xs text-gray-400 mt-1">
                Daftar paket laundry & tarif harga 
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-500 font-bold">✕</button>
        </div>
    @endif

    <div class="grid grid-cols-1 {{ auth()->user()->role == 'owner' ? 'lg:grid-cols-3' : '' }} gap-8">

        @if(auth()->user()->role == 'owner')
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 h-fit">
            <h2 class="text-base font-bold text-navy mb-4">Tambah Paket Layanan</h2>

            <form action="{{ route('layanan.store') }}" method="POST" class="space-y-4" onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = 'Menyimpan...'; btn.classList.add('opacity-50');">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nama Paket Layanan</label>
                    <input type="text" name="nama_layanan" value="{{ old('nama_layanan') }}" placeholder="Contoh: Cuci Ekspress 1 Hari" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Harga Per KG (Rp)</label>
                    <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg') }}" placeholder="7000" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Estimasi Pengerjaan (Hari)</label>
                    <input type="number" name="estimasi_hari" value="{{ old('estimasi_hari', 1) }}" min="1" placeholder="2" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender" required>
                </div>

                <button type="submit" class="btn-motion w-full py-3.5 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                    Simpan Paket Baru
                </button>
            </form>
        </div>
        @endif

        <div class="{{ auth()->user()->role == 'owner' ? 'lg:col-span-2' : 'w-full' }}">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-offwhite border-b border-gray-100 text-[11px] uppercase tracking-wider text-gray-400 font-bold">
                                <th class="py-4 px-6">NAMA PAKET</th>
                                <th class="py-4 px-6">HARGA / KG</th>
                                <th class="py-4 px-6">ESTIMASI PENGERJAAN</th>
                                @if(auth()->user()->role == 'owner')
                                <th class="py-4 px-6 text-center">AKSI</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                            @forelse($layanan as $l)
                                <tr class="hover:bg-offwhite/50 transition">
                                    <td class="py-4 px-6 font-bold text-navy">{{ $l->nama_layanan }}</td>
                                    <td class="py-4 px-6 font-extrabold text-emerald-600">Rp{{ number_format($l->harga_per_kg, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6 font-semibold text-gray-500">{{ $l->estimasi_hari }} Hari</td>
                                    
                                    @if(auth()->user()->role == 'owner')
                                    <td class="py-4 px-6 text-center">
                                        <form action="{{ route('layanan.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket harga ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl text-[11px] font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-400 text-xs">Belum ada daftar harga layanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>