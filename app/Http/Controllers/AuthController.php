<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ---------- LOGIN ----------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi input (pengganti: if ($nim === '' || $password === ''))
        $credentials = $request->validate([
            'nim'      => ['required'],
            'password' => ['required'],
        ], [
            'nim.required'      => 'NIM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. Cek NIM + password ke tabel users.
        //    Auth::attempt otomatis membandingkan hash (pengganti password_verify)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // 3. Ganti ID sesi (pengganti session_regenerate_id(true))
            $request->session()->regenerate();

            // 4. Arahkan sesuai role (pengganti header("Location: ..."))
            return redirect()->route(
                Auth::user()->isAdmin() ? 'admin.dashboard' : 'mahasiswa.dashboard'
            );
        }

        // Gagal: kembali ke form, isi ulang NIM, tampilkan pesan error
        return back()
            ->withErrors(['nim' => 'NIM atau password salah.'])
            ->onlyInput('nim');
    }

    // ---------- REGISTRASI ----------
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Aturan sama seperti di register.php lama
        $data = $request->validate([
            'nim'      => ['required', 'regex:/^[0-9]{9}$/', 'unique:users,nim'],
            'nama'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp'    => ['required', 'regex:/^[0-9]{10,15}$/'],
            'password' => ['required', 'min:6', 'confirmed'], // "confirmed" = harus sama dengan password_confirmation
        ], [
            'nim.required'       => 'NIM wajib diisi.',
            'nim.regex'          => 'NIM harus terdiri dari 9 digit angka.',
            'nim.unique'         => 'NIM sudah terdaftar!',
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar!',
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'no_hp.regex'        => 'Nomor HP harus terdiri dari 10 sampai 15 digit angka.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama!',
        ]);

        // role diisi manual 'mahasiswa', TIDAK diambil dari form,
        // jadi orang tidak bisa mendaftar sebagai admin.
        User::create([
            'nim'          => $data['nim'],
            'nama_lengkap' => $data['nama'],
            'email'        => $data['email'],
            'no_hp'        => $data['no_hp'],
            'password'     => $data['password'],   // di-hash otomatis oleh model User
            'role'         => 'mahasiswa',
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan login.');
    }

    // ---------- LOGOUT ----------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();       // hapus data sesi
        $request->session()->regenerateToken();  // token CSRF baru

        return redirect()->route('login');
    }
}
