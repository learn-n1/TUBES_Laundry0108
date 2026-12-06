<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    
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
<body class="font-sans antialiased bg-offwhite min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">

    <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-lavender/30 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-indigo-200/40 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10 my-8">
        
        <div class="flex items-center justify-center gap-3 mb-6">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="Laundry Logo" class="h-16 w-auto object-contain">
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-lavender/40 rounded-[32px] p-8 shadow-xl shadow-indigo-100/50">
            
            <div class="mb-6">
                <h1 class="text-xl font-extrabold text-navy">Create Account</h1>
                <p class="text-xs text-gray-500 mt-1 font-medium">Daftar akun pelanggan baru untuk melacak cucian Anda.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama..." class="w-full bg-offwhite border border-gray-200 rounded-2xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required autofocus />
                    @error('name')
                        <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="username" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required />
                    @error('username')
                        <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="example@email.com" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required />
                    @error('email')
                        <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
    <label for="no_hp" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nomor HP / WhatsApp</label>
    <input type="tel" 
           id="no_hp" 
           name="no_hp" 
           value="{{ old('no_hp') }}" 
           placeholder="08.."
           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
           class="w-full px-4 py-3 rounded-2xl bg-gray-50 border-0 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition-all"
           required>
    @error('no_hp')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

                <div>
                    <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900 focus:outline-none"
                            placeholder="Jl. Raya Kebon Jeruk No. 12..."></textarea>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Password</label>
                    <input id="password" type="password" name="password" placeholder="••••••••••••" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required />
                    @error('password')
                        <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••••••" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required />
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-navy to-slate-800 text-white font-bold rounded-2xl hover:opacity-95 transition text-xs shadow-lg shadow-navy/20 mt-2">
                    Daftar Akun Baru
                </button>

                <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-400 font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-navy font-bold hover:underline">
                        Login di sini
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>