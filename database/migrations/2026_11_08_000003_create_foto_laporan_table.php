<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_laporan', function (Blueprint $table) {
            $table->id('id_foto');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('path_file', 500);
            $table->timestamps();                           // created_at menggantikan uploaded_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_laporan');
    }
};
