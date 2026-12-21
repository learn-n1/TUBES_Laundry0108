<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>
        .flatpickr-calendar {
            background: #ffffff !important;
            border-radius: 20px !important;
            border: 1px solid #C4B5FD !important;
            box-shadow: 0 15px 25px -5px rgba(15, 23, 42, 0.12) !important;
            font-family: inherit !important;
            padding: 6px !important;
        }
        .flatpickr-day.selected, .flatpickr-day.selected:hover {
            background: #0F172A !important;
            border-color: #0F172A !important;
            border-radius: 10px !important;
            font-weight: bold !important;
        }
        .flatpickr-day:hover {
            background: #FAF7FF !important;
            border-radius: 10px !important;
        }
        .flatpickr-months .flatpickr-month {
            color: #0F172A !important;
            font-weight: 800 !important;
        }
    </style>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Buat Transaksi Baru</h1>
            <p class="text-xs text-gray-400 mt-1">Catat pesanan cucian masuk dari pelanggan (Kasir Operasional)</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn-motion px-4 py-2 bg-slate-100 text-navy rounded-xl text-xs font-bold hover:bg-slate-200 transition">
            ← Kembali ke Pesanan
        </a>
    </div>

    <div class="max-w-2xl bg-white p-7 rounded-3xl shadow-sm border border-gray-100 animate-card-entry">
        @if ($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold space-y-1">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-5" onsubmit="const btn = this.querySelector('button[type=submit]'); setTimeout(() => { btn.disabled = true; btn.innerHTML = 'Memproses...'; btn.classList.add('opacity-50'); }, 10);">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Pelanggan</label>
                <select name="pelanggan_id" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all cursor-pointer" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->no_hp }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Paket Layanan</label>
                <select id="layananSelect" name="layanan_id" onchange="hitungTotal()" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all cursor-pointer" required>
                    <option value="" data-harga="0" data-estimasi="0">-- Pilih Paket --</option>
                    @foreach($layanan as $l)
                        <option value="{{ $l->id }}" data-harga="{{ $l->harga_per_kg }}" data-estimasi="{{ $l->estimasi_hari }}" {{ old('layanan_id') == $l->id ? 'selected' : '' }}>
                            {{ $l->nama_layanan }} - Rp{{ number_format($l->harga_per_kg, 0, ',', '.') }}/kg ({{ $l->estimasi_hari }} Hari)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Berat Cucian (Kg)</label>
                    <input type="number" id="beratInput" step="0.1" name="berat_kg" value="{{ old('berat_kg', 1) }}" oninput="hitungTotal()" placeholder="1.0" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Estimasi Selesai</label>
                    <div class="relative">
                        <input type="text" id="estimasiInput" name="tgl_estimasi_selesai" value="{{ old('tgl_estimasi_selesai') }}" placeholder="Pilih tanggal..." class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 cursor-pointer transition-all">
                        <span class="absolute right-3 top-3 text-[9px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-extrabold pointer-events-none">MANUAL / OTOMATIS</span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Contoh: Baju wangi ekstra, lipat rapi..." class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all">{{ old('catatan') }}</textarea>
            </div>

            <div class="bg-navy text-white p-5 rounded-2xl flex items-center justify-between shadow-md shadow-navy/15">
                <div>
                    <div class="text-[10px] uppercase font-bold text-lavender tracking-wider">Total Tagihan</div>
                    <div id="totalPreview" class="text-xl font-extrabold tracking-tight mt-0.5">Rp0</div>
                </div>
                <button type="submit" class="btn-motion px-5 py-3 bg-white text-navy font-extrabold rounded-xl text-xs hover:bg-offwhite transition shadow-sm">
                    Simpan Pesanan &amp; Struk
                </button>
            </div>
        </form>
    </div>

    <script>
        let isUserModifiedDate = false;

        const fp = flatpickr("#estimasiInput", {
            minDate: "today",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "j F Y",
            altInputClass: "w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-navy focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 cursor-pointer transition-all",
            disableMobile: "true",
            onChange: function() {
                isUserModifiedDate = true;
            }
        });

        function hitungTotal() {
            const select = document.getElementById('layananSelect');
            const selectedOption = select.options[select.selectedIndex];
            const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            const estimasiHari = parseInt(selectedOption.getAttribute('data-estimasi')) || 0;
            const berat = parseFloat(document.getElementById('beratInput').value) || 0;

            const total = Math.round(harga * berat);
            document.getElementById('totalPreview').textContent = 'Rp' + total.toLocaleString('id-ID');

            if (estimasiHari > 0 && !isUserModifiedDate) {
                const targetDate = new Date();
                targetDate.setDate(targetDate.getDate() + estimasiHari);
                fp.setDate(targetDate);
            }
        }

        document.addEventListener('DOMContentLoaded', hitungTotal);
    </script>
</x-app-layout>