<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nim', 'nama_lengkap', 'email','no_hp', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // laporan yang dibuat user ini (mahasiswa)
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_user');
    }

    // tanggapan yang ditulis user ini (admin)
    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_admin');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_user');
    }
}
