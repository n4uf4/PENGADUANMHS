<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('id_user', Auth::id())
            ->latest()
            ->paginate(15);

        // tandai semua sebagai dibaca SETELAH daftar diambil,
        // supaya yang baru masih terlihat "baru" di halaman ini
        Notifikasi::where('id_user', Auth::id())
            ->belumDibaca()
            ->update(['dibaca_at' => now()]);

        return view('mahasiswa.notifikasi', compact('notifikasi'));
    }
}