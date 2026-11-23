<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel users (mahasiswa & admin) - sama seperti tabel users di database.sql
        Schema::create('users', function (Blueprint $table) {
            $table->id();                                   // kolom: id (primary key)
            $table->string('nim', 20)->unique();            // login pakai NIM, harus unik
            $table->string('nama_lengkap');
            $table->string('no_hp', 15)->nullable();
            $table->string('password');                     // isinya hash, bukan teks asli
            $table->enum('role', ['mahasiswa', 'admin'])->default('mahasiswa');
            $table->rememberToken();                        // untuk fitur "ingat saya"
            $table->timestamps();                           // created_at & updated_at
        });

        // Tabel sessions: JANGAN dihapus, dipakai Laravel untuk menyimpan sesi login
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
