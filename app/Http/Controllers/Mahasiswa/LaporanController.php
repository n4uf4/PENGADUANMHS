<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLaporanRequest;
use App\Models\FotoLaporan;
use App\Models\Tanggapan;
use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Riwayat laporan milik mahasiswa yang login (+ filter status).
     * Pengganti: mahasiswa/riwayat_laporan.php
     */
    public function index(Request $request)
{
    $userId = Auth::id();
    $statusFilter = $request->query('status', '');

    $query = Laporan::with('kategori')->where('id_user', $userId);

    if (in_array($statusFilter, ['Menunggu', 'Diproses', 'Selesai'], true)) {
        $query->where('status', $statusFilter);
    }

    $laporan = $query->orderByDesc('id_laporan')->get();

    // hitungan untuk kartu statistik (selalu dari semua laporan, bukan yang terfilter)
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

    return view('mahasiswa.laporan.index', compact(
        'laporan', 'statusFilter', 'total', 'menunggu', 'diproses', 'selesai'
    ));
}

    public function create()
{
    $kategori = Kategori::orderBy('nama_kategori')->get();

    return view('mahasiswa.laporan.create', compact('kategori'));
}

public function store(StoreLaporanRequest $request)
{
    // kalau kategori tidak dipilih, pakai kategori pertama (sama seperti versi lama)
    $idKategori = $request->input('id_kategori')
        ?: Kategori::orderBy('id_kategori')->value('id_kategori');

    if (!$idKategori) {
        return back()->withInput()->withErrors(['id_kategori' => 'Tidak ada kategori yang tersedia. Hubungi admin.']);
    }

    DB::transaction(function () use ($request, $idKategori) {
        $laporan = Laporan::create([
            'id_user'     => Auth::id(),
            'id_kategori' => $idKategori,
            'judul'       => trim($request->judul),
            'isi_laporan' => trim($request->isi_laporan),
            'anonim'      => $request->boolean('anonim') ? 'Ya' : 'Tidak',
            'privat'      => $request->boolean('privat') ? 'Ya' : 'Tidak',
            'status'      => 'Menunggu',
        ]);

        foreach ($request->file('foto', []) as $file) {
            $path = $file->store('laporan', 'public'); // storage/app/public/laporan/xxx

            FotoLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'nama_file'  => $file->getClientOriginalName(),
                'path_file'  => $path,
            ]);
        }
    });

    return redirect()
        ->route('mahasiswa.laporan.index')
        ->with('status', 'Laporan berhasil dikirim!');
}

    /**
     * Detail laporan. Pengganti: mahasiswa/detail_laporan.php
     * Parameter Laporan $laporan = "route model binding": Laravel otomatis mengambil
     * data dari id di URL (/laporan/5), dan menampilkan 404 kalau tidak ada.
     */
    public function show(Laporan $laporan)
{
    $userId = Auth::id();

    // boleh dilihat: milik sendiri ATAU laporan publik (privat = 'Tidak')
    if ($laporan->id_user !== $userId && $laporan->privat !== 'Tidak') {
        return redirect()->route('mahasiswa.laporan.index');
    }

    $laporan->load(['kategori', 'user']);

    $foto = FotoLaporan::where('id_laporan', $laporan->id_laporan)->get();

    // tanggapan + nama admin lewat join (tidak bergantung nama relasi di model)
    $tanggapan = Tanggapan::join('users', 'tanggapan.id_admin', '=', 'users.id')
        ->where('tanggapan.id_laporan', $laporan->id_laporan)
        ->orderByDesc('tanggapan.created_at')
        ->select('tanggapan.*', 'users.nama_lengkap')
        ->get();

    $isOwner = $laporan->id_user === $userId;

    return view('mahasiswa.laporan.show', compact('laporan', 'foto', 'tanggapan', 'isOwner'));
}

    /**
 * Pengaman: hanya pemilik + status Menunggu.
 * Mengembalikan redirect kalau tidak boleh, atau null kalau boleh.
 */
private function guardEditable(Laporan $laporan)
{
    if ((int) $laporan->id_user !== (int) Auth::id()) {
        return redirect()->route('mahasiswa.laporan.index');
    }

    if ($laporan->status !== 'Menunggu') {
        return redirect()
            ->route('mahasiswa.laporan.show', $laporan->id_laporan)
            ->withErrors(['status' => 'Laporan hanya dapat diubah saat berstatus Menunggu.']);
    }

    return null;
}

public function edit(Laporan $laporan)
{
    if ($redirect = $this->guardEditable($laporan)) {
        return $redirect;
    }

    $kategori = Kategori::orderBy('nama_kategori')->get();

    return view('mahasiswa.laporan.edit', compact('laporan', 'kategori'));
}

public function update(Request $request, Laporan $laporan)
{
    if ($redirect = $this->guardEditable($laporan)) {
        return $redirect;
    }

    $data = $request->validate([
        'judul'       => ['required', 'string', 'max:200'],
        'isi_laporan' => ['required', 'string', 'max:2000'],
        'id_kategori' => ['nullable', 'integer', 'exists:kategori,id_kategori'],
    ], [
        'judul.required'       => 'Judul wajib diisi.',
        'isi_laporan.required' => 'Isi laporan wajib diisi.',
    ]);

    $laporan->update([
        'judul'       => trim($data['judul']),
        'isi_laporan' => trim($data['isi_laporan']),
        'id_kategori' => $data['id_kategori'] ?? $laporan->id_kategori,
    ]);

    return redirect()
        ->route('mahasiswa.laporan.show', $laporan->id_laporan)
        ->with('status', 'Laporan berhasil diperbarui!');
}

public function destroy(Laporan $laporan)
{
    if ($redirect = $this->guardEditable($laporan)) {
        return $redirect;
    }

    // hapus file foto dari disk dulu; baris foto_laporan ikut terhapus lewat cascadeOnDelete
    foreach (FotoLaporan::where('id_laporan', $laporan->id_laporan)->get() as $foto) {
        Storage::disk('public')->delete($foto->path_file);
    }

    $laporan->delete();

    return redirect()
        ->route('mahasiswa.laporan.index')
        ->with('status', 'Laporan berhasil dihapus.');
}
}