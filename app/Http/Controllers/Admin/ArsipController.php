<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArsipController extends Controller
{
    public function index()
    {
        $arsip = Arsip::join('laporan as l', 'arsip.id_laporan', '=', 'l.id_laporan')
            ->leftJoin('kategori as k', 'l.id_kategori', '=', 'k.id_kategori')
            ->leftJoin('users as u', 'l.id_user', '=', 'u.id')
            ->join('users as adm', 'arsip.diarsipkan_oleh', '=', 'adm.id')
            ->select(
                'arsip.*',
                'l.judul',
                'k.nama_kategori',
                'adm.nama_lengkap as nama_admin',
                DB::raw("CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END as nama_pelapor")
            )
            ->orderByDesc('arsip.created_at')
            ->get();

        // laporan yang belum diarsipkan, untuk dropdown
        $laporanAktif = Laporan::whereNotIn('id_laporan', Arsip::select('id_laporan'))
            ->orderBy('judul')
            ->get(['id_laporan', 'judul']);

        return view('admin.arsip.index', compact('arsip', 'laporanAktif'));
    }

public function store(Request $request)
{
    $data = $request->validate([
        'id_laporan'    => ['required', 'integer', 'exists:laporan,id_laporan', 'unique:arsip,id_laporan'],
        'keterangan'    => ['nullable', 'string', 'max:500'],
        'pesan_pelapor' => ['nullable', 'string', 'max:300'],
    ], [
        'id_laporan.required' => 'Pilih laporan yang akan diarsipkan.',
        'id_laporan.unique'   => 'Laporan ini sudah diarsipkan.',
    ]);

    Arsip::create([
        'id_laporan'      => $data['id_laporan'],
        'diarsipkan_oleh' => Auth::id(),
        'keterangan'      => trim($data['keterangan'] ?? ''),
    ]);

    $laporan = Laporan::findOrFail($data['id_laporan']);
    $tambahan = trim($data['pesan_pelapor'] ?? '');

    Notifikasi::untuk(
        $laporan,
        'arsip',
        'Laporan diarsipkan',
        "Laporan \"{$laporan->judul}\" telah diarsipkan sebagai rujukan dan tidak lagi tampil di daftar laporan aktif."
            . ($tambahan !== '' ? " Pesan admin: {$tambahan}" : '')
    );

    return redirect()
        ->route('admin.arsip.index')
        ->with('status', 'Laporan berhasil diarsipkan!');
}

public function destroy($arsip)
{
    $arsip = Arsip::findOrFail($arsip);
    $laporan = Laporan::findOrFail($arsip->id_laporan);
    $arsip->delete();

    Notifikasi::untuk(
        $laporan,
        'pulihkan',
        'Laporan dipulihkan',
        "Laporan \"{$laporan->judul}\" telah dipulihkan dari arsip dan kembali ke daftar laporan aktif."
    );

    return redirect()
        ->route('admin.arsip.index')
        ->with('status', 'Laporan berhasil dipulihkan dari arsip!');
}
}