<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        // NIM sengaja tidak bisa diubah karena menjadi identitas login
        $data = $request->validate([
            'nama'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/'],
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah dipakai akun lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex'    => 'Nomor HP harus terdiri dari 10 sampai 15 digit angka.',
        ]);

        $user->update([
            'nama_lengkap' => $data['nama'],
            'email'        => $data['email'],
            'no_hp'        => $data['no_hp'],
        ]);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }
}