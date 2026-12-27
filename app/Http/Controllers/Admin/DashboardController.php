<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Support\Facades\DB;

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

            // ---------- Data grafik (semua laporan, termasuk arsip) ----------
        $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // 1) Per kategori (leftJoin supaya kategori dengan 0 laporan tetap tampil)
        $perKategori = DB::table('kategori')
            ->leftJoin('laporan', 'laporan.id_kategori', '=', 'kategori.id_kategori')
            ->selectRaw('kategori.nama_kategori as nama, COUNT(laporan.id_laporan) as total')
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
            ->orderByDesc('total')
            ->get();

        // 2) Per bulan, 12 bulan terakhir (bulan kosong diisi 0 supaya garisnya utuh)
        $mulai = now()->startOfMonth()->subMonths(11);
        $hitungBulan = Laporan::where('created_at', '>=', $mulai)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $labelBulan = [];
        $dataBulan  = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $mulai->copy()->addMonths($i);
            $labelBulan[] = $namaBulan[$m->month] . ' ' . $m->format('y');
            $dataBulan[]  = (int) ($hitungBulan[$m->format('Y-m')] ?? 0);
        }

        // 3) Komposisi status
        $perStatus = Laporan::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // 4) Ringkasan insight
        $kategoriTop = $perKategori->first();
        $idxTop      = array_search(max($dataBulan), $dataBulan);
        $bulanTop    = max($dataBulan) > 0 ? ['label' => $labelBulan[$idxTop], 'total' => $dataBulan[$idxTop]] : null;

        return view('admin.dashboard', compact('total', 'menunggu', 'diproses', 'selesai', 'recent', 
        'perKategori', 'labelBulan', 'dataBulan', 'perStatus', 'kategoriTop', 'bulanTop'));
    }
}