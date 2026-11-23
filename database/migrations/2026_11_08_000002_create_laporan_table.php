<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');

            // foreign key ke users.id; kalau user dihapus, laporannya ikut terhapus
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();

            // foreign key ke kategori.id_kategori (di versi PHP native belum ada FK-nya)
            $table->foreignId('id_kategori')->nullable()
                  ->constrained('kategori', 'id_kategori')->nullOnDelete();

            $table->string('judul');
            $table->text('isi_laporan');
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai'])->default('Menunggu');
            $table->enum('anonim', ['Ya', 'Tidak'])->default('Tidak');
            $table->enum('privat', ['Ya', 'Tidak'])->default('Tidak');
            $table->timestamps();

            $table->index('status');                        // mempercepat filter status
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
