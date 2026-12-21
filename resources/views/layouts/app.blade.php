<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="lenis lenis-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' : '' }}{{ config('app.name', 'Sistem Laundry') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo1.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.css">
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        navy: '#0F172A',
                        offwhite: '#FAF7FF',
                        lavender: '#C4B5FD',
                    }
                }
            }
        }
    </script>

    <style>
        @media (min-width: 768px) and (max-width: 1536px) {
            html {
                font-size: 13px;
            }
        }

        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes cardEntry {
            0% { opacity: 0; transform: translateY(12px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-4px); }
            40%, 80% { transform: translateX(4px); }
        }

        .page-entrance {
            animation: pageFadeIn 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-card-entry {
            animation: cardEntry 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        .skeleton-shimmer {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.6s infinite ease-in-out;
        }

        .hover-card-bounce {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .hover-card-bounce:hover {
            transform: translateY(-5px) scale(1.015);
            box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.08);
            border-color: #C4B5FD;
        }

        .btn-motion {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-motion:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.2);
        }

        .btn-motion:active {
            transform: translateY(0) scale(0.96);
            box-shadow: 0 2px 6px -1px rgba(15, 23, 42, 0.1);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #C4B5FD;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #0F172A;
        }

        input:invalid:not(:placeholder-shown),
        .input-error {
            border-color: #FCA5A5 !important;
            background-color: #FFF5F5 !important;
            animation: shakeError 0.3s ease-in-out;
        }

        input:invalid:not(:placeholder-shown):focus,
        .input-error:focus {
            box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.15) !important;
        }

        input:focus,
        select:focus,
        textarea:focus,
        .flatpickr-input:focus {
            outline: none !important;
            border-color: #C4B5FD !important;
            box-shadow: 0 0 0 2px rgba(196, 181, 253, 0.35) !important;
        }

        select option {
            background-color: #ffffff;
            color: #0F172A;
            padding: 8px 12px;
        }
    </style>
</head>
<body class="font-sans antialiased bg-[#FAF7FF] text-gray-800">
    <div id="pageLoader" class="fixed inset-0 bg-[#FAF7FF] z-[100] flex items-center justify-center transition-opacity duration-300">
        <div class="flex flex-col items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-navy flex items-center justify-center text-white animate-bounce shadow-lg shadow-navy/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4a3 3 0 00-3 3v.2c-2.4.6-4 2.7-4 5.2v.6h14v-.6c0-2.5-1.6-4.6-4-5.2V7a3 3 0 00-3-3z"/>
                </svg>
            </div>
            <div class="h-2 w-28 rounded-full skeleton-shimmer"></div>
        </div>
    </div>

    <div class="min-h-screen flex">
        <aside class="w-56 bg-white border-r border-gray-100 flex flex-col justify-between p-4 shrink-0 h-screen sticky top-0 z-40 overflow-y-auto">
            <div>
                <div class="flex items-center px-2 py-2 mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Laundry" class="h-9 w-auto object-contain">
                </div>

                <nav class="space-y-1.5">
                    <a href="{{ route('dashboard') }}" class="btn-motion flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-navy text-white shadow-md shadow-navy/20' : 'text-gray-400 hover:bg-offwhite hover:text-navy' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dasbor</span>
                    </a>

                    @if(auth()->user()->role == 'owner')
                        <a href="{{ route('laporan.index') }}" class="btn-motion flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('laporan.*') ? 'bg-navy text-white shadow-md shadow-navy/20' : 'text-gray-400 hover:bg-offwhite hover:text-navy' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Laporan</span>
                        </a>
                    @endif

                    <a href="{{ route('transaksi.index') }}" class="btn-motion flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('transaksi.*') ? 'bg-navy text-white shadow-md shadow-navy/20' : 'text-gray-400 hover:bg-offwhite hover:text-navy' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>Pesanan</span>
                    </a>

                    @if(in_array(auth()->user()->role, ['owner', 'karyawan']))
                        <a href="{{ route('layanan.index') }}" class="btn-motion flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('layanan.*') ? 'bg-navy text-white shadow-md shadow-navy/20' : 'text-gray-400 hover:bg-offwhite hover:text-navy' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span>Daftar Harga</span>
                        </a>

                        <a href="{{ route('pelanggan.index') }}" class="btn-motion flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('pelanggan.*') ? 'bg-navy text-white shadow-md shadow-navy/20' : 'text-gray-400 hover:bg-offwhite hover:text-navy' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Pelanggan</span>
                        </a>

                        <a href="{{ route('supplies.index') }}" class="btn-motion flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('supplies.*') ? 'bg-navy text-white shadow-md shadow-navy/20' : 'text-gray-400 hover:bg-offwhite hover:text-navy' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            <span>Stok Bahan</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="pt-4 border-t border-gray-100 mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-motion w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-gray-400 hover:bg-rose-50 hover:text-rose-600 text-sm font-semibold">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white/90 backdrop-blur-md border-b border-gray-100 px-5 py-3 flex items-center justify-between gap-4 sticky top-0 z-30">
                <form action="{{ route('transaksi.index') }}" method="GET" class="relative w-80 max-w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pesanan atau pelanggan..." class="w-full pl-10 pr-4 py-2 bg-offwhite border border-gray-100 rounded-2xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-lavender transition">
                </form>

                <div class="flex items-center gap-3 shrink-0">
                    @php
                        if (auth()->user()->role == 'pelanggan') {
                            $notifBaru = \App\Models\Transaksi::with('pelanggan')->whereHas('pelanggan', function ($q) {
                                $q->where('nama', auth()->user()->name);
                            })->latest()->take(5)->get();
                        } else {
                            $notifBaru = \App\Models\Transaksi::with('pelanggan')->latest()->take(5)->get();
                        }

                        $roleLabels = [
                            'owner' => 'Pemilik',
                            'karyawan' => 'Karyawan',
                            'pelanggan' => 'Pelanggan',
                        ];
                        $roleLabel = $roleLabels[strtolower(auth()->user()->role)] ?? auth()->user()->role;
                    @endphp

                    <div class="relative">
                        <button onclick="toggleNotifMenu()" class="btn-motion p-2 text-gray-400 hover:text-navy rounded-2xl hover:bg-offwhite relative focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if($notifBaru->count() > 0)
                                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full animate-ping"></span>
                                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full"></span>
                            @endif
                        </button>

                        <div id="notifDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 p-4 space-y-3 z-50 animate-card-entry" style="animation-delay: 0s;">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                                <span class="text-xs font-bold text-gray-800">Notifikasi Sistem</span>
                                <span class="text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-md font-bold">Terbaru</span>
                            </div>

                            <div class="max-h-64 overflow-y-auto overflow-x-hidden custom-scrollbar space-y-2.5 pr-1.5 text-xs" data-lenis-prevent>
                                @forelse($notifBaru as $n)
                                    <div class="p-2.5 bg-offwhite rounded-xl border border-gray-100 flex items-start justify-between gap-2 hover-card-bounce">
                                        <div>
                                            <div class="font-bold text-gray-800">
                                                @if($n->status_bayar == 'lunas')
                                                    <span class="text-emerald-600">✓ Pembayaran Lunas</span>
                                                @else
                                                    <span class="text-indigo-600">📦 Pesanan Baru Masuk</span>
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-gray-500 mt-0.5">#{{ substr($n->kode_transaksi, -5) }} - {{ $n->pelanggan->nama ?? 'Pelanggan' }}</div>
                                            <div class="text-[10px] text-gray-400 mt-1">{{ $n->created_at->locale('id')->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-gray-400 py-3 text-xs">Belum ada notifikasi.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <button onclick="toggleProfileMenu()" class="btn-motion flex items-center gap-2.5 p-1.5 rounded-2xl hover:bg-offwhite focus:outline-none">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset(auth()->user()->avatar) }}" class="w-9 h-9 rounded-full object-cover border border-lavender" alt="Foto Profil">
                            @else
                                <div class="w-9 h-9 rounded-full bg-lavender/40 text-navy border border-lavender flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                            @endif
                            <span class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</span>
                        </button>

                        <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 animate-card-entry">
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset(auth()->user()->avatar) }}" class="w-9 h-9 rounded-full object-cover border border-lavender shrink-0" alt="Foto Profil">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-lavender/40 text-navy flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-navy truncate">{{ auth()->user()->name }}</div>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[10px] font-extrabold rounded-md uppercase">
                                        Peran: {{ $roleLabel }}
                                    </span>
                                </div>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-offwhite transition">
                                <span>Ubah Profil</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                    Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-5 page-entrance min-w-0">
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script>
        const lenis = new Lenis({
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            touchMultiplier: 2
        });

        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);

        window.addEventListener('DOMContentLoaded', () => {
            const loader = document.getElementById('pageLoader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => loader.style.display = 'none', 300);
            }
        });

        function toggleProfileMenu() {
            document.getElementById('notifDropdown')?.classList.add('hidden');
            document.getElementById('profileDropdown')?.classList.toggle('hidden');
        }

        function toggleNotifMenu() {
            document.getElementById('profileDropdown')?.classList.add('hidden');
            document.getElementById('notifDropdown')?.classList.toggle('hidden');
        }
    </script>

    @if (session('success'))
        <div id="toastSuccess" class="fixed bottom-6 right-6 bg-navy text-white px-5 py-3.5 rounded-2xl shadow-2xl z-[100] flex items-center gap-3 animate-card-entry border border-lavender/30">
            <span class="w-2.5 h-2.5 bg-emerald-400 rounded-full animate-pulse"></span>
            <span class="text-xs font-bold">{{ session('success') }}</span>
            <button onclick="document.getElementById('toastSuccess').remove()" class="text-gray-400 hover:text-white font-bold ml-2 focus:outline-none">✕</button>
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('toastSuccess');
                if (toast) {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 4000);
        </script>
    @endif

    <script>
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
        }
    </script>
</body>
</html>