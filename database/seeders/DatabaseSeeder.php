<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 5 kategori awal
        foreach (['Akademik', 'Fasilitas', 'Keuangan', 'Dosen', 'Lainnya'] as $nama) {
            DB::table('kategori')->updateOrInsert(
                ['nama_kategori' => $nama],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // Akun admin. GANTI password-nya dengan yang kalian rahasiakan sendiri,
        // jangan pakai password dari README repo lama.
        User::updateOrCreate(
            ['nim' => '111111111'],
            [
                'nama_lengkap' => 'Administrator',
                'no_hp'        => '-',
                'password'     => Hash::make('GW-admin23'),
                'role'         => 'admin',
            ]
        );
    }
}

