<x-app-layout>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Data Pelanggan</h1>
            <p class="text-xs text-gray-400 mt-1">Data master pelanggan laundry</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-semibold flex items-center justify-between animate-card-entry">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 font-bold">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center justify-between animate-card-entry">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 font-bold">✕</button>
        </div>
    @endif

    <div class="grid grid-cols-1 {{ auth()->user()->role == 'karyawan' ? 'lg:grid-cols-3' : '' }} gap-6">
        @if(auth()->user()->role == 'karyawan')
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 h-fit animate-card-entry">
                <h2 class="text-base font-bold text-navy mb-4">Tambah Pelanggan Baru</h2>

                <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-3.5" onsubmit="const btn = this.querySelector('button[type=submit]'); setTimeout(() => { btn.disabled = true; btn.innerHTML = 'Menyimpan...'; btn.classList.add('opacity-50'); }, 10);">
                    @csrf
                    <div>
                        <label for="nama" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Pelanggan</label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Masukkan nama..."
                               class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all"
                               required>
                        @error('nama')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor HP / WhatsApp</label>
                        <input type="tel"
                               id="no_hp"
                               name="no_hp"
                               value="{{ old('no_hp') }}"
                               placeholder="08xxxxxxxxxx"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all"
                               required>
                        @error('no_hp')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Email Pelanggan</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all"
                               required>
                        @error('email')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat</label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="3"
                                  placeholder="Alamat rumah..."
                                  class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all resize-none"
                                  required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-motion w-full py-2.5 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Simpan Pelanggan
                    </button>
                </form>
            </div>
        @endif

        <div class="{{ auth()->user()->role == 'karyawan' ? 'lg:col-span-2' : 'w-full' }} space-y-4 animate-card-entry">
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100">
                <form action="{{ route('pelanggan.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor HP..." class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40">
                    <button type="submit" class="px-4 py-2 bg-navy text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition whitespace-nowrap">
                        Cari
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="max-h-[420px] overflow-y-auto overflow-x-auto custom-scrollbar" data-lenis-prevent>
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky top-0 bg-offwhite border-b border-gray-100 text-[10px] uppercase tracking-wider text-gray-400 font-bold z-10">
                            <tr>
                                <th class="py-3 px-3.5 whitespace-nowrap">NAMA</th>
                                <th class="py-3 px-3.5 whitespace-nowrap">NO. HP</th>
                                <th class="py-3 px-3.5">ALAMAT</th>
                                @if(auth()->user()->role == 'karyawan')
                                    <th class="py-3 px-3.5 text-center whitespace-nowrap">AKSI</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                            @forelse($pelanggan as $index => $p)
                                <tr class="hover:bg-offwhite/70 transition-all duration-200 group" style="animation: cardEntry 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; animation-delay: {{ $index * 0.04 }}s;">
                                    <td class="py-3 px-3.5 font-bold text-navy group-hover:text-indigo-600 transition-colors leading-tight">{{ $p->nama }}</td>
                                    <td class="py-3 px-3.5 font-bold text-blue-600 whitespace-nowrap">{{ $p->no_hp }}</td>
                                    <td class="py-3 px-3.5 text-gray-500 leading-tight max-w-[200px]">{{ $p->alamat ?? '-' }}</td>
                                    @if(auth()->user()->role == 'karyawan')
                                        <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                            <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')" class="inline">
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
                                    <td colspan="{{ auth()->user()->role == 'karyawan' ? 4 : 3 }}" class="py-10 text-center text-gray-400 text-xs">Belum ada data pelanggan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($pelanggan->hasPages())
                    <div class="p-3 border-t border-gray-100">
                        {{ $pelanggan->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>