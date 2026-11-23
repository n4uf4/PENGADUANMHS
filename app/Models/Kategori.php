<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';          // nama tabel (bukan "kategoris")
    protected $primaryKey = 'id_kategori';  // primary key bukan "id"

    protected $fillable = ['nama_kategori'];

    // satu kategori punya banyak laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_kategori', 'id_kategori');
    }
}
