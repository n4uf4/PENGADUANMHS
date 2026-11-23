<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoLaporan;
use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;
use App\Http\Controllers\Admin\ArsipController;

use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /** Daftar semua laporan + cari + filter. Pengganti: admin/laporan.php */
public function index(Request $request)
{
    $statusFilter = $request->query('status', '');
    $search       = trim((string) $request->query('search', ''));

    $query = Laporan::with(['kategori', 'user']);

    if (in_array($statusFilter, ['Menunggu', 'Diproses', 'Selesai'], true)) {
        $query->where('status', $statusFilter);
    } else {
        $statusFilter = '';
    }

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
              ->orWhere('isi_laporan', 'like', "%{$search}%");
        });
    }

    $laporan = $query->latest()->paginate(10)->withQueryString();

    $counts = Laporan::selectRaw("COUNT(*) as total,
            SUM(status = 'Menunggu') as menunggu,
            SUM(status = 'Diproses') as diproses,
            SUM(status = 'Selesai')  as selesai")
        ->first();

    $total    = (int) $counts->total;
    $menunggu = (int) $counts->menunggu;
    $diproses = (int) $counts->diproses;
    $selesai  = (int) $counts->selesai;

    return view('admin.laporan.index', compact(
        'laporan', 'statusFilter', 'search', 'total', 'menunggu', 'diproses', 'selesai'
    ));
}

    /** Detail lengkap. Pengganti: admin/detail_laporan.php */
public function show(Laporan $laporan)
{
    $laporan->load(['kategori', 'user']);

    $foto = FotoLaporan::where('id_laporan', $laporan->id_laporan)->get();

    $tanggapan = Tanggapan::join('users', 'tanggapan.id_admin', '=', 'users.id')
        ->where('tanggapan.id_laporan', $laporan->id_laporan)
        ->orderByDesc('tanggapan.created_at')
        ->select('tanggapan.*', 'users.nama_lengkap')
        ->get();

    return view('admin.laporan.show', compact('laporan', 'foto', 'tanggapan'));
}

public function updateStatus(Request $request, Laporan $laporan)
{
    $data = $request->validate([
        'status' => ['required', 'in:Menunggu,Diproses,Selesai'],
    ], [
        'status.in' => 'Status tidak valid.',
    ]);

    $lama = $laporan->status;
    $laporan->update(['status' => $data['status']]);

    // notifikasi hanya kalau status benar-benar berubah
    if ($lama !== $data['status']) {
        $pesan = match ($data['status']) {
            'Diproses' => "Laporan \"{$laporan->judul}\" sedang dalam proses peninjauan oleh admin.",
            'Selesai'  => "Laporan \"{$laporan->judul}\" telah dinyatakan selesai.",
            default    => "Status laporan \"{$laporan->judul}\" dikembalikan menjadi Menunggu.",
        };

        Notifikasi::untuk($laporan, 'status', 'Status laporan diperbarui', $pesan);
    }

    return redirect()
        ->route('admin.laporan.show', $laporan->id_laporan)
        ->with('status', 'Status berhasil diperbarui!');
}

public function storeTanggapan(Request $request, Laporan $laporan)
{
    $data = $request->validate([
        'tanggapan' => ['required', 'string', 'max:2000'],
    ], [
        'tanggapan.required' => 'Tanggapan tidak boleh kosong!',
    ]);

    Tanggapan::create([
        'id_laporan' => $laporan->id_laporan,
        'id_admin'   => Auth::id(),
        'tanggapan'  => trim($data['tanggapan']),
    ]);

    Notifikasi::untuk(
        $laporan,
        'tanggapan',
        'Tanggapan baru dari admin',
        "Admin menanggapi laporan \"{$laporan->judul}\"."
    );

    return redirect()
        ->route('admin.laporan.show', $laporan->id_laporan)
        ->with('status', 'Tanggapan berhasil ditambahkan!');
}

    /** Hapus laporan apa pun. Pengganti: admin/hapus_laporan.php */
public function destroy(Laporan $laporan)
{
    foreach (FotoLaporan::where('id_laporan', $laporan->id_laporan)->get() as $foto) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($foto->path_file);
    }

    $laporan->delete();

    return redirect()
        ->route('admin.laporan.index')
        ->with('status', 'Laporan berhasil dihapus.');
}
}