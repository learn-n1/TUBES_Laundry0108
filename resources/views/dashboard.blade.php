<x-app-layout>
    @php
        $userRole = strtolower(auth()->user()->role);
    @endphp

    @if($userRole === 'pelanggan')
        <div class="space-y-8">
            <div class="animate-card-entry hover-card-bounce relative overflow-hidden bg-gradient-to-r from-navy via-slate-800 to-slate-900 text-white p-8 rounded-3xl shadow-xl shadow-navy/10">
                <div class="absolute inset-0 bg-repeat opacity-15 pointer-events-none mix-blend-overlay" style="background-image: url('{{ asset('images/laundry-pattern.jpg') }}'); background-size: 240px;"></div>

                <div class="relative z-10">
                    <div class="inline-block px-3 py-1 bg-white/10 text-lavender text-[10px] font-extrabold uppercase rounded-lg mb-2 tracking-wider">
                        Pelanggan
                    </div>
                    <h1 class="text-2xl font-extrabold">Halo, {{ auth()->user()->name }}! 👋</h1>
                    <p class="text-xs text-slate-300 mt-1">Pantau status pengerjaan cucian Anda dan lakukan pembayaran QRIS dengan mudah di sini.</p>
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-lg font-bold text-navy">Pesanan Cucian Saya</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($transaksiTerbaru as $index => $trx)
                        <div class="animate-card-entry hover-card-bounce bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between space-y-4" style="animation-delay: {{ 0.2 + ($index * 0.1) }}s;">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-extrabold text-navy">#{{ ltrim(substr($trx->kode_transaksi, -5), '-') }}</span>
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold tracking-wide
                                        @if($trx->status == 'antrean') bg-red-100 text-red-600
                                        @elseif($trx->status == 'selesai') bg-green-100 text-green-600
                                        @else bg-amber-100 text-amber-700 @endif">
                                        {{ strtoupper(str_replace('_', ' ', $trx->status)) }}
                                    </span>
                                </div>

                                <div class="text-xs text-gray-400 mb-2">{{ $trx->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB</div>
                                <h3 class="font-extrabold text-navy text-base mb-1">{{ $trx->layanan?->nama_layanan ?? '-' }}</h3>
                                <div class="text-xs text-gray-500 mb-3">Berat: <span class="font-bold text-navy">{{ $trx->berat_kg }} kg</span></div>

                                <div class="p-3 bg-offwhite rounded-2xl flex items-center justify-between text-xs border border-lavender/30">
                                    <span class="text-gray-500 font-semibold">Total Tagihan:</span>
                                    <span class="font-extrabold text-navy">Rp{{ number_format($trx->total_bayar, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-gray-100 flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $trx->status_bayar == 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ strtoupper(str_replace('_', ' ', $trx->status_bayar)) }}
                                </span>

                                <a href="{{ route('transaksi.show', $trx->id) }}" class="btn-motion px-4 py-2 bg-navy text-white rounded-xl text-xs font-bold shadow-md shadow-navy/20">
                                    Detail &amp; QRIS
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white p-8 rounded-3xl text-center text-gray-400 text-xs border border-gray-100">
                            Belum ada riwayat transaksi cucian atas nama Anda.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        @if($userRole === 'owner')
            <div class="animate-card-entry hover-card-bounce relative overflow-hidden bg-gradient-to-r from-navy via-slate-800 to-slate-900 text-white p-6 rounded-3xl shadow-xl shadow-navy/10 mb-8">
                <div class="absolute inset-0 bg-repeat opacity-15 pointer-events-none mix-blend-overlay" style="background-image: url('{{ asset('images/laundry-pattern.jpg') }}'); background-size: 240px;"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-block px-3 py-1 bg-white/10 text-lavender text-[10px] font-extrabold uppercase rounded-lg mb-2 tracking-wider">
                            Dasbor Pemilik
                        </div>
                        <h2 class="text-xl font-extrabold">Selamat datang kembali, {{ auth()->user()->name }}!</h2>
                        <p class="text-xs text-slate-300 mt-1">Sistem pencatatan otomatis untuk pengawasan gerai laundry Anda.</p>
                    </div>
                    <a href="{{ route('laporan.index') }}" class="btn-motion px-5 py-3 bg-white text-navy font-extrabold rounded-2xl text-xs hover:bg-offwhite flex items-center justify-center gap-2 shrink-0 shadow-md">
                        <svg class="w-4 h-4 text-navy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Buka Laporan Keuangan &amp; PDF</span>
                    </a>
                </div>
            </div>
        @endif

        <div class="flex items-center justify-between mb-8 animate-card-entry" style="animation-delay: 0.15s;">
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Ringkasan Dasbor</h1>
            <div class="text-sm font-semibold text-gray-400">
                {{ now()->locale('id')->isoFormat('D MMM YYYY, dddd') }}
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                @if($userRole !== 'owner')
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-base font-bold text-navy">Pesanan Terbaru</h2>
                            <a href="{{ route('transaksi.index') }}" class="btn-motion text-xs font-bold text-gray-400 hover:text-navy">Lihat Semua</a>
                        </div>

                        <div class="flex items-center gap-5 overflow-x-auto pb-3 scrollbar-none">
                            @if($userRole === 'karyawan')
                                <a href="{{ route('transaksi.create') }}" class="btn-motion w-56 h-44 shrink-0 bg-white border-2 border-dashed border-gray-200 rounded-3xl flex flex-col items-center justify-center gap-2 hover:border-navy hover:bg-offwhite transition group shadow-sm">
                                    <div class="w-10 h-10 rounded-2xl bg-offwhite group-hover:bg-navy text-navy group-hover:text-white flex items-center justify-center transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-navy">Pesanan Baru</span>
                                </a>
                            @endif

                            @forelse($transaksiTerbaru as $index => $trx)
                                <div class="animate-card-entry hover-card-bounce w-56 h-44 shrink-0 bg-white p-5 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between" style="animation-delay: {{ 0.2 + ($index * 0.08) }}s;">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-bold text-gray-400">#{{ ltrim(substr($trx->kode_transaksi, -5), '-') }}</span>
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wide
                                                @if($trx->status == 'antrean') bg-red-100 text-red-600
                                                @elseif($trx->status == 'selesai') bg-green-100 text-green-600
                                                @else bg-amber-100 text-amber-700 @endif">
                                                {{ strtoupper(str_replace('_', ' ', $trx->status)) }}
                                            </span>
                                        </div>
                                        <div class="text-xs text-gray-400 font-medium mb-1">{{ $trx->created_at->locale('id')->isoFormat('D MMM YYYY') }}</div>
                                        <h3 class="font-bold text-navy text-base truncate">{{ $trx->pelanggan?->nama ?? '-' }}</h3>
                                        <div class="flex items-center justify-between mt-1">
                                            <span class="text-xs text-gray-400 truncate max-w-[100px]">{{ $trx->layanan?->nama_layanan ?? '-' }}</span>
                                            <span class="text-xs font-bold text-navy">Rp{{ number_format($trx->total_bayar, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right pt-2">
                                        <a href="{{ route('transaksi.show', $trx->id) }}" class="btn-motion inline-block text-xs font-bold text-indigo-600 hover:text-navy">Perbarui →</a>
                                    </div>
                                </div>
                            @empty
                                <div class="w-56 h-44 shrink-0 bg-white p-5 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between">
                                    <div class="space-y-3">
                                        <div class="h-4 w-20 rounded skeleton-shimmer"></div>
                                        <div class="h-6 w-36 rounded skeleton-shimmer"></div>
                                        <div class="h-4 w-28 rounded skeleton-shimmer"></div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-5">
                        <div class="animate-card-entry hover-card-bounce bg-navy text-white p-6 rounded-3xl shadow-lg shadow-navy/15" style="animation-delay: 0.3s;">
                            <div class="flex items-center justify-between text-xs text-lavender font-medium mb-3">
                                <span>Saldo Masuk</span>
                                <form action="{{ route('dashboard') }}" method="GET">
                                    @foreach(['log_module', 'log_from', 'log_to'] as $param)
                                        @if(request()->filled($param))
                                            <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                                        @endif
                                    @endforeach
                                    <select name="range" onchange="this.form.submit()" class="bg-slate-800 text-lavender border border-lavender/20 text-xs font-semibold rounded-xl px-2.5 py-1 focus:outline-none cursor-pointer">
                                        <option value="7" {{ $range == '7' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                        <option value="30" {{ $range == '30' ? 'selected' : '' }}>30 Hari Terakhir</option>
                                        <option value="all" {{ $range == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                                    </select>
                                </form>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="text-3xl font-bold tracking-tight" id="balanceText">
                                    Rp{{ number_format($balance, 0, ',', '.') }}
                                </div>
                                <button onclick="toggleBalance()" class="btn-motion p-1 hover:text-lavender">
                                    <svg class="w-5 h-5 text-lavender" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="animate-card-entry hover-card-bounce bg-white p-6 rounded-3xl shadow-sm border border-gray-100" style="animation-delay: 0.35s;">
                            <div class="flex items-center justify-between text-xs text-gray-400 font-medium mb-3">
                                <span>Belum Dibayar</span>
                                <form action="{{ route('dashboard') }}" method="GET">
                                    @foreach(['log_module', 'log_from', 'log_to'] as $param)
                                        @if(request()->filled($param))
                                            <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                                        @endif
                                    @endforeach
                                    <select name="range" onchange="this.form.submit()" class="bg-offwhite text-gray-600 border border-gray-200 text-xs font-semibold rounded-xl px-2.5 py-1 focus:outline-none cursor-pointer">
                                        <option value="7" {{ $range == '7' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                        <option value="30" {{ $range == '30' ? 'selected' : '' }}>30 Hari Terakhir</option>
                                        <option value="all" {{ $range == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                                    </select>
                                </form>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="text-3xl font-extrabold text-navy tracking-tight" id="unpaidText">
                                    Rp{{ number_format($unpaidOrders, 0, ',', '.') }}
                                </div>
                                <button onclick="toggleUnpaid()" class="btn-motion p-1 hover:text-navy">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="animate-card-entry hover-card-bounce bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between" style="animation-delay: 0.4s;">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-navy flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 font-medium">Pesanan Antrean</div>
                                <div class="text-xl font-extrabold text-navy mt-0.5">{{ $pendingCount }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 font-medium">Sedang Diproses</div>
                                <div class="text-xl font-extrabold text-navy mt-0.5">{{ $onProgressCount }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 font-medium">Pesanan Selesai</div>
                                <div class="text-xl font-extrabold text-navy mt-0.5">{{ $finishedCount }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($userRole === 'owner')
                    @php
                        $logs = $activityLogs ?? collect();
                        $hasLogFilter = request()->filled('log_module') || request()->filled('log_from') || request()->filled('log_to');
                        $badgeStyles = [
                            'stok' => 'bg-indigo-50 text-indigo-700',
                            'pembayaran' => 'bg-emerald-50 text-emerald-700',
                            'status' => 'bg-amber-50 text-amber-700',
                            'tambah' => 'bg-blue-50 text-blue-700',
                            'ubah' => 'bg-purple-50 text-purple-700',
                            'hapus' => 'bg-rose-50 text-rose-700',
                        ];
                        $moduleLabels = [
                            'Supplies' => 'Stok Bahan',
                            'Orders' => 'Pesanan',
                            'Pembayaran' => 'Pembayaran',
                            'Customers' => 'Pelanggan',
                        ];
                        $roleLabels = [
                            'owner' => 'Pemilik',
                            'karyawan' => 'Karyawan',
                            'pelanggan' => 'Pelanggan',
                        ];
                    @endphp

                    <div class="animate-card-entry hover-card-bounce bg-white p-6 rounded-3xl shadow-sm border border-gray-100" style="animation-delay: 0.45s;">
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <div>
                                <h3 class="text-base font-bold text-navy">Log Aktivitas Sistem</h3>
                                <p class="text-xs text-gray-400">Riwayat aktivitas karyawan, pemilik, dan pelanggan (pesanan, pembayaran, stok, dan akun).</p>
                            </div>
                            <span id="activityLogCount" class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                {{ $logs->count() }} {{ $hasLogFilter ? 'Ditemukan' : 'Terbaru' }}
                            </span>
                        </div>

                        <form id="activityLogFilterForm" action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-end gap-2.5 mb-5">
                            <input type="hidden" name="range" value="{{ $range }}">
                            <div class="flex-1 min-w-[140px]">
                                <label for="log_module" class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Bagian</label>
                                <select id="log_module" name="log_module" class="w-full bg-offwhite text-gray-700 border border-gray-200 text-xs font-semibold rounded-xl px-3 py-2 focus:outline-none focus:border-navy cursor-pointer">
                                    <option value="">Semua Bagian</option>
                                    <option value="Supplies" {{ request('log_module') === 'Supplies' ? 'selected' : '' }}>Stok Bahan</option>
                                    <option value="Orders" {{ request('log_module') === 'Orders' ? 'selected' : '' }}>Pesanan</option>
                                    <option value="Pembayaran" {{ request('log_module') === 'Pembayaran' ? 'selected' : '' }}>Pembayaran</option>
                                    <option value="Customers" {{ request('log_module') === 'Customers' ? 'selected' : '' }}>Pelanggan</option>
                                </select>
                            </div>
                            <div class="flex-1 min-w-[130px]">
                                <label for="log_from" class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Dari Tanggal</label>
                                <input type="date" id="log_from" name="log_from" value="{{ request('log_from') }}" class="w-full bg-offwhite text-gray-700 border border-gray-200 text-xs font-semibold rounded-xl px-3 py-2 focus:outline-none focus:border-navy">
                            </div>
                            <div class="flex-1 min-w-[130px]">
                                <label for="log_to" class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                                <input type="date" id="log_to" name="log_to" value="{{ request('log_to') }}" class="w-full bg-offwhite text-gray-700 border border-gray-200 text-xs font-semibold rounded-xl px-3 py-2 focus:outline-none focus:border-navy">
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="submit" class="btn-motion bg-navy text-white text-xs font-bold rounded-xl px-4 py-2 hover:bg-slate-800">
                                    Terapkan
                                </button>
                                <a id="activityLogResetBtn" href="{{ route('dashboard', ['range' => $range]) }}" class="btn-motion bg-offwhite text-gray-600 border border-gray-200 text-xs font-bold rounded-xl px-3 py-2 hover:text-navy {{ $hasLogFilter ? '' : 'hidden' }}">
                                    Atur Ulang
                                </a>
                            </div>
                        </form>

                        <div id="activityLogList" class="max-h-[340px] overflow-y-auto overflow-x-hidden custom-scrollbar divide-y divide-gray-100 pr-1.5 transition-opacity duration-200" data-lenis-prevent>
                            @forelse($logs as $log)
                                @php
                                    $badgeClass = $badgeStyles[$log->action] ?? 'bg-gray-100 text-gray-700';
                                    $actorName = ($log->user->name ?? '') ?: 'Pengguna';
                                    $actorRoleLabel = $roleLabels[strtolower($log->user->role ?? '')] ?? null;
                                    $initials = collect(explode(' ', trim($actorName)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                                        ->implode('');
                                @endphp

                                <div class="py-3.5 flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-700 flex items-center justify-center text-xs font-bold shrink-0">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-navy">{{ $actorName }}</span>
                                                @if($actorRoleLabel)
                                                    <span class="text-[10px] font-semibold text-gray-400">({{ $actorRoleLabel }})</span>
                                                @endif
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $badgeClass }}">
                                                    {{ $moduleLabels[$log->module] ?? $log->module }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-600 mt-1 break-words">{{ $log->description }}</p>
                                        </div>
                                    </div>

                                    <div class="text-right shrink-0">
                                        <p class="text-[11px] font-medium text-slate-700">{{ $log->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB</p>
                                        <p class="text-[10px] text-gray-400">{{ $log->created_at->locale('id')->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center">
                                    <p class="text-sm font-medium text-gray-400">
                                        {{ $hasLogFilter ? 'Tidak ada aktivitas yang cocok dengan filter yang dipilih.' : 'Belum ada aktivitas yang tercatat.' }}
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="animate-card-entry hover-card-bounce bg-white p-6 rounded-3xl shadow-sm border border-gray-100" style="animation-delay: 0.45s;">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-navy text-sm">Stok Bahan</h3>
                        <a href="{{ route('supplies.index') }}" class="btn-motion text-xs text-gray-400 font-medium hover:text-navy">Kelola</a>
                    </div>

                    <div class="max-h-[250px] overflow-y-auto overflow-x-hidden custom-scrollbar pr-1.5 space-y-4" data-lenis-prevent>
                        @forelse($supplies as $sup)
                            @php
                                $percent = min(100, max(5, round(($sup->stok / max(1, $sup->stok_maksimal)) * 100)));
                                $isLow = $sup->stok <= $sup->stok_minimal;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                    <span class="text-navy">
                                        {{ $sup->nama_barang }}
                                        @if($isLow)<span class="text-rose-500 animate-pulse"> ⚠</span>@endif
                                    </span>
                                    <span class="text-gray-400">{{ $sup->stok }} {{ $sup->satuan }} tersisa</span>
                                </div>
                                <div class="w-full bg-offwhite h-2.5 rounded-full overflow-hidden border border-gray-100">
                                    <div class="{{ $isLow ? 'bg-amber-400' : 'bg-navy' }} h-full rounded-full transition-all duration-700 ease-out" style="width: {{ $percent }}%;"></div>
                                </div>
                            </div>
                        @empty
                            <div class="space-y-3">
                                <div class="h-3 w-full rounded skeleton-shimmer"></div>
                                <div class="h-3 w-3/4 rounded skeleton-shimmer"></div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="animate-card-entry hover-card-bounce bg-white p-6 rounded-3xl shadow-sm border border-gray-100" style="animation-delay: 0.5s;">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-navy text-sm">Total Pelanggan</h3>
                        <form action="{{ route('dashboard') }}" method="GET">
                            @foreach(['log_module', 'log_from', 'log_to'] as $param)
                                @if(request()->filled($param))
                                    <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                                @endif
                            @endforeach
                            <select name="range" onchange="this.form.submit()" class="bg-offwhite text-gray-600 border border-gray-200 text-xs font-semibold rounded-xl px-2.5 py-1 focus:outline-none cursor-pointer">
                                <option value="7" {{ $range == '7' ? 'selected' : '' }}>7 Hari Terakhir</option>
                                <option value="30" {{ $range == '30' ? 'selected' : '' }}>30 Hari Terakhir</option>
                                <option value="all" {{ $range == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                            </select>
                        </form>
                    </div>

                    <div class="flex flex-col items-center justify-center py-2">
                        <div class="relative w-36 h-36 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <path class="text-slate-100" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-navy transition-all duration-1000 ease-out" stroke-dasharray="{{ $chartPercentage }}, 100" stroke-width="4.5" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>

                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-xl font-extrabold text-navy">{{ $totalCustomer }}</span>
                                <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Total</span>
                            </div>
                        </div>

                        <div class="mt-4 text-center space-y-1">
                            <div class="text-xs font-bold text-navy">
                                <span class="font-extrabold text-navy text-sm">{{ $returningCustomersCount }}</span> pelanggan lama
                            </div>
                            <div class="text-xs font-medium text-gray-400">
                                <span class="font-bold text-gray-700">{{ $newCustomersCount }}</span> pelanggan baru
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let realBalance = "Rp{{ number_format($balance, 0, ',', '.') }}";
            let realUnpaid = "Rp{{ number_format($unpaidOrders, 0, ',', '.') }}";
            let isBalanceHidden = false;
            let isUnpaidHidden = false;

            function toggleBalance() {
                const balanceEl = document.getElementById('balanceText');
                isBalanceHidden = !isBalanceHidden;
                balanceEl.textContent = isBalanceHidden ? 'Rp ••••••••' : realBalance;
            }

            function toggleUnpaid() {
                const unpaidEl = document.getElementById('unpaidText');
                isUnpaidHidden = !isUnpaidHidden;
                unpaidEl.textContent = isUnpaidHidden ? 'Rp ••••••••' : realUnpaid;
            }

            const filterForm = document.getElementById('activityLogFilterForm');

            if (filterForm) {
                const logList = document.getElementById('activityLogList');
                const logCount = document.getElementById('activityLogCount');
                const resetBtn = document.getElementById('activityLogResetBtn');
                const moduleSelect = document.getElementById('log_module');
                const fromInput = document.getElementById('log_from');
                const toInput = document.getElementById('log_to');
                let activeController = null;

                const syncRangeFormInputs = (params) => {
                    document.querySelectorAll('form').forEach((form) => {
                        if (form === filterForm || !form.querySelector('select[name="range"]')) {
                            return;
                        }
                        ['log_module', 'log_from', 'log_to'].forEach((key) => {
                            const value = params.get(key) || '';
                            let input = form.querySelector(`input[name="${key}"]`);
                            if (value) {
                                if (!input) {
                                    input = document.createElement('input');
                                    input.type = 'hidden';
                                    input.name = key;
                                    form.appendChild(input);
                                }
                                input.value = value;
                            } else if (input) {
                                input.remove();
                            }
                        });
                    });
                };

                const toggleResetButton = (params) => {
                    if (!resetBtn) {
                        return;
                    }
                    const hasFilter = Boolean(params.get('log_module') || params.get('log_from') || params.get('log_to'));
                    resetBtn.classList.toggle('hidden', !hasFilter);
                };

                const fetchFilteredLogs = async () => {
                    if (activeController) {
                        activeController.abort();
                    }

                    const currentController = new AbortController();
                    activeController = currentController;

                    const params = new URLSearchParams();
                    for (const [key, value] of new FormData(filterForm).entries()) {
                        if (value) {
                            params.set(key, value);
                        }
                    }

                    const queryString = params.toString();
                    const targetUrl = queryString ? `${filterForm.action}?${queryString}` : filterForm.action;

                    logList.classList.add('opacity-50', 'pointer-events-none');

                    try {
                        const response = await fetch(targetUrl, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            signal: currentController.signal,
                        });

                        if (!response.ok) {
                            filterForm.submit();
                            return;
                        }

                        const html = await response.text();
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const nextList = doc.getElementById('activityLogList');
                        const nextCount = doc.getElementById('activityLogCount');

                        if (!nextList || !nextCount) {
                            window.location.href = targetUrl;
                            return;
                        }

                        logList.innerHTML = nextList.innerHTML;
                        logList.scrollTop = 0;
                        logCount.textContent = nextCount.textContent.trim();
                        toggleResetButton(params);
                        syncRangeFormInputs(params);
                        window.history.replaceState({}, '', targetUrl);
                    } catch (error) {
                        if (error.name !== 'AbortError') {
                            filterForm.submit();
                        }
                    } finally {
                        if (activeController === currentController) {
                            logList.classList.remove('opacity-50', 'pointer-events-none');
                        }
                    }
                };

                [moduleSelect, fromInput, toInput].forEach((field) => {
                    if (field) {
                        field.addEventListener('change', fetchFilteredLogs);
                    }
                });

                filterForm.addEventListener('submit', (event) => {
                    event.preventDefault();
                    fetchFilteredLogs();
                });

                if (resetBtn) {
                    resetBtn.addEventListener('click', (event) => {
                        event.preventDefault();
                        moduleSelect.value = '';
                        fromInput.value = '';
                        toInput.value = '';
                        fetchFilteredLogs();
                    });
                }
            }
        </script>
    @endif
</x-app-layout>