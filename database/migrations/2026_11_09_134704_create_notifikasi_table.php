<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_laporan')->nullable()
                ->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->string('tipe', 20);          // status | tanggapan | arsip | pulihkan
            $table->string('judul', 120);
            $table->text('pesan');
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();

            $table->index(['id_user', 'dibaca_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};