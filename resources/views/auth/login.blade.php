<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - {{ config('app.name', 'Sistem Laundry') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo1.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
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

<body class="font-sans antialiased min-h-screen w-full overflow-x-hidden overflow-y-auto flex items-center justify-center p-4 py-8 relative bg-repeat bg-center"
      style="background-image: url('{{ asset('images/laundry-pattern.jpg') }}'); background-size: 260px;">

    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-[#FAF7FF]/70 via-[#FAF7FF]/50 to-[#C4B5FD]/30"></div>
        <div class="absolute top-[-10%] left-[-10%] w-[450px] h-[450px] bg-lavender/40 rounded-full blur-[90px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[450px] h-[450px] bg-indigo-200/40 rounded-full blur-[90px]"></div>
    </div>

    <div class="w-full max-w-md relative z-10 flex flex-col justify-center">
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Laundry" class="h-24 w-auto object-contain drop-shadow-sm">
        </div>

        <div class="bg-white/95 backdrop-blur-sm border border-lavender/80 rounded-[28px] p-6 sm:p-7 shadow-2xl shadow-navy/10">
            <div class="mb-5">
                <h1 class="text-xl font-extrabold text-navy">Masuk Akun</h1>
                <p class="text-xs text-gray-500 mt-0.5 font-medium">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 p-2.5 bg-green-50 border border-green-200 text-green-700 rounded-xl text-xs font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-1.5">
                            <span>⚠</span>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required autofocus />
                </div>

                <div>
                    <label for="password" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" placeholder="••••••••••••" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required />
                </div>

                <div class="flex items-center">
                    <label for="remember_me" class="relative inline-flex items-center cursor-pointer gap-2.5 select-none">
                        <input id="remember_me" type="checkbox" name="remember" class="sr-only peer" />
                        <div class="w-9 h-5 bg-gray-300 peer-checked:bg-navy rounded-full transition-colors duration-200"></div>
                        <div class="absolute left-[2px] top-[2px] w-4 h-4 bg-white rounded-full transition-transform duration-200 peer-checked:translate-x-4 shadow-sm"></div>
                        <span class="text-xs font-semibold text-gray-700">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md shadow-navy/20 mt-1">
                    Masuk
                </button>

                <div class="pt-3 border-t border-gray-100 flex flex-col items-center text-xs font-semibold">
                    <div class="text-gray-400">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-navy font-bold hover:underline">
                            Daftar Akun Baru
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="text-center text-[11px] text-gray-500 font-medium mt-4 flex justify-center items-center gap-3">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Sistem Laundry') }}</span>
            <span>·</span>
            <button type="button" onclick="openPrivacyModal()" class="hover:underline font-semibold text-gray-600 focus:outline-none">
                Kebijakan Privasi
            </button>
        </div>
    </div>

    <div id="privacyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/45 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="privacyModalTitle">
        <div class="bg-white w-full max-w-lg rounded-[28px] border border-lavender/60 shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 id="privacyModalTitle" class="text-base font-extrabold text-navy">Kebijakan Privasi</h2>
                    <p class="text-[11px] text-gray-400 font-medium mt-0.5">Pembaruan terakhir: Desember 2026</p>
                </div>
                <button type="button" onclick="closePrivacyModal()" aria-label="Tutup" class="w-8 h-8 rounded-xl bg-offwhite hover:bg-gray-100 text-gray-500 hover:text-navy font-bold flex items-center justify-center transition focus:outline-none">
                    ✕
                </button>
            </div>

            <div class="overflow-y-auto px-6 py-5 space-y-4 text-xs text-gray-600 leading-relaxed">
                <section>
                    <h3 class="font-bold text-navy mb-1">1. Data yang Dikumpulkan</h3>
                    <p>
                        Saat Anda mendaftar atau menggunakan layanan {{ config('app.name', 'Sistem Laundry') }}, sistem menyimpan data yang Anda berikan berupa nama lengkap, nama pengguna, alamat email, nomor HP/WhatsApp, alamat, serta riwayat pesanan dan status pembayaran.
                    </p>
                </section>

                <section>
                    <h3 class="font-bold text-navy mb-1">2. Tujuan Penggunaan Data</h3>
                    <p>
                        Data tersebut digunakan khusus untuk memproses pesanan laundry, menampilkan status pengerjaan cucian, mencetak nota transaksi, menghubungi pelanggan terkait pesanan, serta mendukung pencatatan dan laporan operasional internal.
                    </p>
                </section>

                <section>
                    <h3 class="font-bold text-navy mb-1">3. Keamanan dan Pembatasan Akses</h3>
                    <p>
                        Kata sandi disimpan dalam bentuk terenkripsi, sesi masuk dilindungi oleh mekanisme keamanan aplikasi, dan akses terhadap data dibatasi berdasarkan peran akun (pemilik, karyawan, dan pelanggan). Data pribadi tidak diperjualbelikan atau dibagikan kepada pihak luar di luar kebutuhan operasional layanan.
                    </p>
                </section>

                <section>
                    <h3 class="font-bold text-navy mb-1">4. Pengelolaan dan Penghapusan Data</h3>
                    <p>
                        Anda dapat memperbarui informasi akun melalui menu Ubah Profil setelah masuk. Untuk permintaan koreksi riwayat atau penghapusan akun, silakan hubungi pengelola laundry secara langsung.
                    </p>
                </section>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 flex justify-end bg-offwhite/50">
                <button type="button" onclick="closePrivacyModal()" class="px-5 py-2.5 bg-navy text-white text-xs font-bold rounded-2xl hover:bg-slate-800 transition shadow-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        const privacyModal = document.getElementById('privacyModal');

        function openPrivacyModal() {
            privacyModal.classList.remove('hidden');
            privacyModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closePrivacyModal() {
            privacyModal.classList.add('hidden');
            privacyModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        privacyModal.addEventListener('click', (event) => {
            if (event.target === privacyModal) {
                closePrivacyModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !privacyModal.classList.contains('hidden')) {
                closePrivacyModal();
            }
        });
    </script>
</body>
</html>