<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';

    protected $fillable = ['id_user', 'id_laporan', 'tipe', 'judul', 'pesan', 'dibaca_at'];

    protected $casts = ['dibaca_at' => 'datetime'];

    // Satu pintu untuk membuat notifikasi, dipanggil dari controller admin
    public static function untuk(Laporan $laporan, string $tipe, string $judul, string $pesan): self
    {
        return static::create([
            'id_user'    => $laporan->id_user,
            'id_laporan' => $laporan->id_laporan,
            'tipe'       => $tipe,
            'judul'      => $judul,
            'pesan'      => $pesan,
        ]);
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function scopeBelumDibaca($query)
    {
        return $query->whereNull('dibaca_at');
    }

    public function getIconAttribute(): string
    {
        return match ($this->tipe) {
            'tanggapan' => 'forum',
            'arsip'     => 'archive',
            'pulihkan'  => 'restore',
            default     => 'pending_actions',
        };
    }
}