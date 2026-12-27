<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // satu query untuk semua hitungan (lebih efisien dari 4 query terpisah)
        $counts = Laporan::where('id_user', $userId)
            ->selectRaw("COUNT(*) as total,
                SUM(status = 'Menunggu') as menunggu,
                SUM(status = 'Diproses') as diproses,
                SUM(status = 'Selesai')  as selesai")
            ->first();

        $total    = (int) $counts->total;
        $menunggu = (int) $counts->menunggu;
        $diproses = (int) $counts->diproses;
        $selesai  = (int) $counts->selesai;

        $recent = Laporan::with('kategori')
            ->where('id_user', $userId)
            ->latest()
            ->limit(5)
            ->get();

        $publicReports = Laporan::with(['kategori', 'user', 'foto'])
            ->publik()
            ->latest('id_laporan')
            ->limit(6)
            ->get();

        return view('mahasiswa.dashboard', compact(
            'total', 'menunggu', 'diproses', 'selesai', 'recent', 'publicReports'
        ));
    }
}