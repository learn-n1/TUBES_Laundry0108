<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Pengaturan Akun</h1>
            <p class="text-xs text-gray-400 mt-1">Kelola informasi profil, foto profil, dan kata sandi akun</p>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-base font-bold text-navy mb-1">Informasi Profil</h2>
            <p class="text-xs text-gray-400 mb-6">Perbarui foto profil, nama, dan alamat email akun Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-6">
                    <div class="shrink-0">
                        @if(auth()->user()->avatar)
                            <img id="avatarPreview" src="{{ asset(auth()->user()->avatar) }}" class="w-20 h-20 rounded-full object-cover border-2 border-lavender shadow-sm" alt="Foto Profil">
                        @else
                            <div id="avatarPlaceholder" class="w-20 h-20 rounded-full bg-lavender/40 text-navy font-extrabold text-xl flex items-center justify-center border-2 border-lavender">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <img id="avatarPreview" src="#" class="hidden w-20 h-20 rounded-full object-cover border-2 border-lavender shadow-sm" alt="Foto Profil">
                        @endif
                    </div>

                    <div>
                        <label for="avatarInput" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Foto Profil</label>
                        <input type="file" name="avatar" id="avatarInput" accept="image/png,image/jpeg,image/gif" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-navy file:text-white hover:file:bg-slate-800 cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">Format: JPG, PNG, GIF (Maksimal 2MB)</p>
                        @error('avatar')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    @error('name')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    @error('email')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="btn-motion px-6 py-3 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Simpan Perubahan
                    </button>
                    @if (session('status') === 'profile-updated')
                        <span class="text-xs font-semibold text-emerald-600">Berhasil disimpan.</span>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-base font-bold text-navy mb-1">Perbarui Kata Sandi</h2>
            <p class="text-xs text-gray-400 mb-6">Pastikan akun Anda menggunakan kata sandi yang kuat.</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Kata Sandi Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    @if ($errors->updatePassword->has('password'))
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="w-full bg-offwhite border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-lavender focus:ring-1 focus:ring-lavender/40 transition-all" required>
                    @if ($errors->updatePassword->has('password_confirmation'))
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="btn-motion px-6 py-3 bg-navy text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Simpan Kata Sandi
                    </button>
                    @if (session('status') === 'password-updated')
                        <span class="text-xs font-semibold text-emerald-600">Kata sandi berhasil diperbarui.</span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('avatarInput')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const preview = document.getElementById('avatarPreview');
                    const placeholder = document.getElementById('avatarPlaceholder');
                    preview.src = evt.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>