<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // Form "masukkan email"
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    // Kirim tautan reset ke email
    public function sendLink(Request $request)
    {
        $request->validate(
            ['email' => ['required', 'email']],
            ['email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.']
        );

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email reset: '.$e->getMessage());
            return back()->withErrors(['email' => 'Email gagal dikirim. Coba lagi beberapa saat.'])->onlyInput('email');
        }

        // Pesan sama apa pun hasilnya, supaya orang tidak bisa menebak email mana yang terdaftar
        return back()->with('status', 'Jika email terdaftar, tautan atur ulang kata sandi sudah dikirim. Cek kotak masuk atau folder spam.');
    }

    // Form "password baru" (dibuka dari tautan di email)
    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Simpan password baru
    public function reset(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama!',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password'       => $password,          // di-hash otomatis oleh model User
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan login.');
        }

        return back()->withErrors(['email' => 'Tautan tidak valid atau sudah kedaluwarsa. Minta tautan baru.'])->onlyInput('email');
    }
}