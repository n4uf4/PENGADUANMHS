<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $table = 'arsip';
    protected $primaryKey = 'id_arsip';

    protected $fillable = ['id_laporan', 'diarsipkan_oleh', 'keterangan'];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'diarsipkan_oleh');
    }
}
