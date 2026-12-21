<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Laundry') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo1.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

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
</head>
<body class="font-sans antialiased bg-offwhite text-gray-800 min-h-screen flex flex-col">
    <header class="w-full max-w-5xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Laundry" class="h-10 w-auto object-contain">
        </a>

        @if (Route::has('login'))
            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-2xl bg-navy text-white text-sm font-semibold shadow-md shadow-navy/20 hover:opacity-90 transition">
                        Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-2xl text-navy text-sm font-semibold hover:bg-white border border-transparent hover:border-gray-100 transition">
                        Masuk
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-2xl bg-navy text-white text-sm font-semibold shadow-md shadow-navy/20 hover:opacity-90 transition">
                            Daftar
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="flex-1 flex items-center justify-center px-6 py-10">
        <div class="w-full max-w-5xl bg-white rounded-3xl border border-gray-100 shadow-sm p-8 sm:p-12 lg:p-16">
            <div class="max-w-2xl">
                <span class="inline-block px-3 py-1 rounded-full bg-lavender/30 text-navy text-xs font-bold tracking-wide uppercase mb-5">
                    Sistem Laundry
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-navy leading-tight tracking-tight">
                    Kelola operasional laundry lebih rapi dan cepat.
                </h1>

                <p class="mt-4 text-sm sm:text-base text-gray-500 leading-relaxed">
                    Pantau pesanan masuk, status pengerjaan cucian, data pelanggan, stok bahan, dan laporan pendapatan dalam satu tempat.
                </p>

                @if (Route::has('login'))
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-2xl bg-navy text-white text-sm font-semibold shadow-md shadow-navy/20 hover:opacity-90 transition">
                                Buka Dasbor
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3 rounded-2xl bg-navy text-white text-sm font-semibold shadow-md shadow-navy/20 hover:opacity-90 transition">
                                Masuk ke Akun
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-3 rounded-2xl bg-offwhite text-navy border border-lavender/60 text-sm font-semibold hover:bg-lavender/20 transition">
                                    Buat Akun Baru
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <div class="text-sm font-bold text-navy">Pesanan &amp; Status</div>
                    <p class="mt-1 text-xs text-gray-500 leading-relaxed">
                        Pencatatan order, kode transaksi, dan status pembayaran dalam satu alur.
                    </p>
                </div>

                <div>
                    <div class="text-sm font-bold text-navy">Pelanggan &amp; Harga</div>
                    <p class="mt-1 text-xs text-gray-500 leading-relaxed">
                        Kelola daftar layanan, tarif per paket, dan riwayat pelanggan dengan mudah.
                    </p>
                </div>

                <div>
                    <div class="text-sm font-bold text-navy">Stok &amp; Laporan</div>
                    <p class="mt-1 text-xs text-gray-500 leading-relaxed">
                        Pantau pemakaian bahan baku dan cetak laporan keuangan secara ringkas.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <footer class="w-full max-w-5xl mx-auto px-6 py-6 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} {{ config('app.name', 'Sistem Laundry') }}
    </footer>
</body>
</html>