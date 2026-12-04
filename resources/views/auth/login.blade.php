<!DOCTYPE html>
<html lang="id" class="h-full overflow-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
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
    <style>
        html, body {
            height: 100vh;
            margin: 0;
            padding: 0;
            overflow: hidden !important;
        }
    </style>
</head>

<body class="font-sans antialiased h-screen w-screen overflow-hidden flex items-center justify-center p-4 relative bg-repeat bg-center" 
      style="background-image: url('{{ asset('images/laundry-pattern.jpg') }}'); background-size: 260px;">

    <div class="absolute inset-0 bg-gradient-to-br from-[#FAF7FF]/70 via-[#FAF7FF]/50 to-[#C4B5FD]/30 pointer-events-none"></div>

    <div class="absolute top-[-10%] left-[-10%] w-[450px] h-[450px] bg-lavender/40 rounded-full blur-[90px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[450px] h-[450px] bg-indigo-200/40 rounded-full blur-[90px] pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10 flex flex-col justify-center">
        
        <div class="flex justify-center mb-6">
    <img src="{{ asset('images/logo.png') }}" alt="Laundry Logo" class="h-24 w-auto object-contain drop-shadow-sm">
</div>

        <div class="bg-white/95 backdrop-blur-sm border border-lavender/80 rounded-[28px] p-6 shadow-2xl shadow-navy/10">
            
            <div class="mb-3">
                <h1 class="text-xl font-extrabold text-navy">Login Account</h1>
                <p class="text-xs text-gray-500 mt-0.5 font-medium">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
            </div>

            @if (session('status'))
                <div class="mb-3 p-2 bg-green-50 border border-green-200 text-green-700 rounded-xl text-xs font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
    <div class="mb-3 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-semibold space-y-1">
        @foreach ($errors->all() as $error)
            <div class="flex items-center gap-1.5">
                <span>⚠</span>
                <span>{{ $error }}</span>
            </div>
            @endforeach
            </div>
            @endif

            <button type="button" class="w-full py-2 px-4 bg-white border border-gray-200 hover:border-lavender rounded-2xl text-xs font-bold text-gray-700 flex items-center justify-center gap-3 transition shadow-sm hover:shadow">
                <svg class="w-4 h-4" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>Continue with Google</span>
            </button>

            <div class="flex items-center gap-3 my-3">
                <div class="h-[1px] bg-gray-200 flex-1"></div>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">or</span>
                <div class="h-[1px] bg-gray-200 flex-1"></div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-3">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="example@email.com" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required autofocus />
                </div>

                <div>
                    <label for="password" class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1">Password</label>
                    <input id="password" type="password" name="password" placeholder="••••••••••••" class="w-full bg-offwhite border border-gray-200 rounded-2xl px-3.5 py-2 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-lavender focus:bg-white transition" required />
                </div>

                <div class="flex items-center">
                    <label for="remember_me" class="relative inline-flex items-center cursor-pointer gap-2.5 select-none">
                        <input id="remember_me" type="checkbox" name="remember" class="sr-only peer" />
                        <div class="w-9 h-5 bg-gray-300 peer-checked:bg-navy rounded-full transition-colors duration-200"></div>
                        <div class="absolute left-[2px] top-[2px] w-4 h-4 bg-white rounded-full transition-transform duration-200 peer-checked:translate-x-4 shadow-sm"></div>
                        <span class="text-xs font-semibold text-gray-700">Remember Me</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md shadow-navy/20 mt-1">
                    Login
                </button>

                <div class="pt-2 border-t border-gray-100 flex flex-col items-center text-xs font-semibold">
                    <div class="text-gray-400">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-navy font-bold hover:underline">
                            Create a New Account
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="text-center text-[11px] text-gray-500 font-medium mt-3 flex justify-center items-center gap-3">
            <span>© 2026 Laundry System</span>
            <span>·</span>
            <a href="#" class="hover:underline">Privacy Policy</a>
        </div>
    </div>

</body>
</html>