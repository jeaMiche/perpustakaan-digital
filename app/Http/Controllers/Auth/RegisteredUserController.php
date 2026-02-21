<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Menangani permintaan registrasi masuk.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input sesuai dengan field di gambar form kamu
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username'     => ['required', 'string', 'max:255', 'unique:users'],
            'nis'          => ['required', 'string', 'max:20'],
            'kelas'        => ['required', 'string', 'max:50'],
            'alamat'       => ['required', 'string'],
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Simpan ke tabel users
        // Pastikan kolom-kolom ini sudah ada di migration tabel users kamu
        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'nis'          => $request->nis,
            'kelas'        => $request->kelas,
            'alamat'       => $request->alamat,
            'password'     => Hash::make($request->password),
            'role'         => 'siswa', // Otomatis menjadi siswa saat daftar
        ]);

        event(new Registered($user));

        // 3. Langsung login setelah daftar
        Auth::login($user);

        // 4. Arahkan ke dashboard
        return redirect(route('dashboard', absolute: false));
    }
}