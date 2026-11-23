<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_user', 'id_kategori', 'judul', 'isi_laporan',
        'status', 'anonim', 'privat',
    ];

    // laporan ini dibuat oleh satu user (mahasiswa)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function foto()
    {
        return $this->hasMany(FotoLaporan::class, 'id_laporan', 'id_laporan');
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_laporan', 'id_laporan')->latest();
    }

    public function arsip()
    {
        return $this->hasOne(Arsip::class, 'id_laporan', 'id_laporan');
    }

    // Pengganti: CASE WHEN l.anonim = 'Ya' THEN 'Anonim' ELSE u.nama_lengkap END
    // Pemakaian: $laporan->nama_pelapor
    public function getNamaPelaporAttribute(): string
    {
        return $this->anonim === 'Ya' ? 'Anonim' : $this->user->nama_lengkap;
    }

    // Pengganti: WHERE privat = 'Tidak'
    // Pemakaian: Laporan::publik()->get()
    public function scopePublik($query)
    {
        return $query->where('privat', 'Tidak');
    }

        // Pemakaian di view: $laporan->badge_class
    // Jadi peta warna status cukup ditulis sekali di sini
    public function getAdminBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Menunggu' => 'bg-error-container text-on-error-container',
            'Diproses' => 'bg-surface-container-highest text-secondary',
            'Selesai'  => 'bg-primary-container/20 text-on-primary-container',
            default    => 'bg-surface-container-highest text-on-surface-variant',
        };
    }
}
