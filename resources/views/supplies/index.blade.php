<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Manajemen Stok Bahan</h1>
            <p class="text-xs text-gray-400 mt-1">Kelola persediaan bahan baku laundry</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-semibold flex items-center justify-between animate-card-entry">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 font-bold">✕</button>
        </div>
    @endif

    <div class="grid grid-cols-1 {{ auth()->user()->role == 'owner' ? 'lg:grid-cols-3' : '' }} gap-6">
        @if(auth()->user()->role == 'owner')
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 h-fit animate-card-entry">
                <h2 class="text-base font-bold text-navy mb-4">Tambah Stok Bahan Baru</h2>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold space-y-1">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('supplies.store') }}" method="POST" class="space-y-3.5" onsubmit="const btn = this.querySelector('button[type=submit]'); setTimeout(() => { btn.disabled = true; btn.innerHTML = 'Menyimpan...'; btn.classList.add('opacity-50'); }, 10);">
                    @csrf
                    <div>
                        <label for="nama_bahan" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Bahan</label>
                        <input type="text" id="nama_bahan" name="nama_bahan" value="{{ old('nama_bahan') }}" placeholder="Contoh: Deterjen Cair" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    </div>

                    <div>
                        <label for="stok" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Jumlah Stok</label>
                        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok') }}" placeholder="20" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    </div>

                    <div>
                        <label for="satuan" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Satuan</label>
                        <select id="satuan"
                                name="satuan"
                                class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all cursor-pointer"
                                required>
                        <option value="">-- Pilih Satuan --</option>
                        <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs</option>
                        <option value="ml" {{ old('satuan') == 'ml' ? 'selected' : '' }}>ml</option>
                        <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="liter" {{ old('satuan') == 'liter' ? 'selected' : '' }}>liter</option>
                        <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>gram</option>
                        </select>
                        @error('satuan')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-motion w-full py-2.5 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Simpan Stok Bahan
                    </button>
                </form>
            </div>
        @endif

        <div class="{{ auth()->user()->role == 'owner' ? 'lg:col-span-2' : 'w-full' }} animate-card-entry">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-navy">Daftar Stok Bahan</h2>
                        <p class="text-[11px] text-gray-400">Total {{ $supplies->count() }} jenis bahan terdaftar</p>
                    </div>
                </div>

                <div class="max-h-[420px] overflow-y-auto overflow-x-auto custom-scrollbar" data-lenis-prevent>
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky top-0 bg-offwhite border-b border-gray-100 text-[10px] uppercase tracking-wider text-gray-400 font-bold z-10">
                            <tr>
                                <th class="py-3 px-3.5">NAMA BAHAN</th>
                                <th class="py-3 px-3 whitespace-nowrap">STOK</th>
                                <th class="py-3 px-3 whitespace-nowrap">STATUS</th>
                                <th class="py-3 px-3.5 text-center whitespace-nowrap">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                            @forelse($supplies as $index => $s)
                                <tr class="hover:bg-offwhite/70 transition-all duration-200 group" style="animation: cardEntry 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; animation-delay: {{ $index * 0.05 }}s;">
                                    <td class="py-3 px-3.5 font-bold text-navy group-hover:text-indigo-600 transition-colors leading-tight">
                                        {{ $s->nama_tampil }}
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="font-extrabold text-navy text-xs">
                                            {{ $s->stok }} <span class="text-[10px] text-gray-400 font-semibold">{{ $s->satuan }}</span>
                                        </span>
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap">
                                        @if($s->stok <= 5)
                                            <span class="inline-block px-2 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 animate-pulse whitespace-nowrap">
                                                ⚠ Menipis
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 whitespace-nowrap">
                                                ✓ Aman
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button"
                                                    data-id="{{ $s->id }}"
                                                    data-nama="{{ $s->nama_tampil }}"
                                                    data-stok="{{ $s->stok }}"
                                                    onclick="openEditModal(this)"
                                                    class="px-2.5 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-xl text-[11px] font-bold transition-all shadow-sm whitespace-nowrap">
                                                Ubah
                                            </button>

                                            @if(auth()->user()->role == 'owner')
                                                <form action="{{ route('supplies.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus bahan ini?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl text-[11px] font-bold transition-all whitespace-nowrap">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-400 text-xs">Belum ada data stok bahan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="modalEditStok" class="hidden fixed inset-0 z-50 bg-navy/40 backdrop-blur-sm items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="bg-white rounded-3xl p-6 w-full max-w-sm shadow-2xl border border-lavender/40 animate-card-entry">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-navy" id="modalTitle">Perbarui Stok Bahan</h3>
                <button type="button" onclick="closeEditModal()" aria-label="Tutup" class="text-gray-400 hover:text-navy font-bold text-sm">✕</button>
            </div>

            <form id="formEditStok" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="inputModalStok" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Jumlah Stok Baru</label>
                    <input type="number" id="inputModalStok" name="stok" min="0" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40" required>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="w-1/2 py-2.5 bg-slate-100 text-navy font-bold rounded-xl text-xs hover:bg-slate-200 transition">
                        Batal
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 bg-navy text-white font-bold rounded-xl text-xs hover:bg-slate-800 transition shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modalEditStok = document.getElementById('modalEditStok');

        function openEditModal(button) {
            document.getElementById('modalTitle').textContent = 'Perbarui Stok: ' + button.dataset.nama;
            document.getElementById('inputModalStok').value = button.dataset.stok;

            const form = document.getElementById('formEditStok');
            form.action = "{{ url('supplies') }}/" + button.dataset.id;

            modalEditStok.classList.remove('hidden');
            modalEditStok.classList.add('flex');
        }

        function closeEditModal() {
            modalEditStok.classList.add('hidden');
            modalEditStok.classList.remove('flex');
        }

        modalEditStok.addEventListener('click', (event) => {
            if (event.target === modalEditStok) {
                closeEditModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modalEditStok.classList.contains('hidden')) {
                closeEditModal();
            }
        });
    </script>
</x-app-layout>