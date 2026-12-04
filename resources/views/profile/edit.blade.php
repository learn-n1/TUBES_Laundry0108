<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Account Settings</h1>
            <p class="text-xs text-gray-400 mt-1">Kelola informasi profil, foto profil, dan kata sandi akun</p>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-base font-bold text-gray-900 mb-1">Profile Information</h2>
            <p class="text-xs text-gray-400 mb-6">Perbarui foto profil, nama, dan alamat email akun Anda.</p>

            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('patch')

                <div class="flex items-center gap-6">
                    <div class="shrink-0">
                        @if(auth()->user()->avatar)
                            <img id="avatarPreview" src="{{ asset(auth()->user()->avatar) }}" class="w-20 h-20 rounded-full object-cover border-2 border-slate-800 shadow-sm" alt="Foto Profil">
                        @else
                            <div id="avatarPlaceholder" class="w-20 h-20 rounded-full bg-blue-100 text-[#2b3e60] font-extrabold text-xl flex items-center justify-center border-2 border-blue-200">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <img id="avatarPreview" src="#" class="hidden w-20 h-20 rounded-full object-cover border-2 border-slate-800 shadow-sm" alt="Foto Profil">
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Foto Profil</label>
                        <input type="file" name="avatar" id="avatarInput" accept="image/*" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800 cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">Format: JPG, PNG, GIF (Maksimal 2MB)</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-slate-800" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-slate-800" required>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="px-6 py-3 bg-slate-900 text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Save Changes
                    </button>
                    @if (session('status') === 'profile-updated')
                        <span class="text-xs font-semibold text-green-600">Saved successfully.</span>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-base font-bold text-gray-900 mb-1">Update Password</h2>
            <p class="text-xs text-gray-400 mb-6">Pastikan akun Anda menggunakan kata sandi yang kuat.</p>

            <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Current Password</label>
                    <input type="password" name="current_password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-slate-800">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">New Password</label>
                    <input type="password" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-slate-800">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-slate-800">
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="px-6 py-3 bg-slate-900 text-white font-bold rounded-2xl hover:bg-slate-800 transition text-xs shadow-md">
                        Save Password
                    </button>
                    @if (session('status') === 'password-updated')
                        <span class="text-xs font-semibold text-green-600">Password updated.</span>
                    @endif
                </div>
            </form>
        </div>

    </div>

    <script>
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const preview = document.getElementById('avatarPreview');
                    const placeholder = document.getElementById('avatarPlaceholder');
                    preview.src = evt.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>