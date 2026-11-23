<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = Laporan::selectRaw("COUNT(*) as total,
                SUM(status = 'Menunggu') as menunggu,
                SUM(status = 'Diproses') as diproses,
                SUM(status = 'Selesai')  as selesai")
            ->first();

        $total    = (int) $counts->total;
        $menunggu = (int) $counts->menunggu;
        $diproses = (int) $counts->diproses;
        $selesai  = (int) $counts->selesai;

        $recent = Laporan::with(['kategori', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('total', 'menunggu', 'diproses', 'selesai', 'recent'));
    }
}