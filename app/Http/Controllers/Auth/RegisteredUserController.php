<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', 'unique:users,username'],
        'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'no_hp'    => ['required', 'numeric', 'digits_between:10,14'],
        'alamat'   => ['required', 'string'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ], [
        'no_hp.numeric'        => 'Nomor HP wajib berupa angka.',
        'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 hingga 14 digit.',
    ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
        ]);

        Pelanggan::create([
            'nama' => $request->name,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        ActivityLog::record(
    'tambah',
    'Customers',
    "Pelanggan mendaftar akun baru: {$user->name}",
    $user->id
);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
