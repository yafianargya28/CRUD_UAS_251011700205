<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel Data Jadwal Kereta Api (NIM berakhiran 5).
     *
     * Kolom wajib : id_jadwal, gambar, nama_kereta, stasiun_awal,
     *               stasiun_tujuan, waktu_keberangkatan, waktu_kedatangan
     * Kolom tambahan (opsional, pendukung) : kelas, harga_tiket
     */
    public function up(): void
    {
        Schema::create('jadwal_kereta', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->string('gambar');
            $table->string('nama_kereta', 100);
            $table->string('stasiun_awal', 100);
            $table->string('stasiun_tujuan', 100);
            $table->dateTime('waktu_keberangkatan');
            $table->dateTime('waktu_kedatangan');
            $table->string('kelas', 20)->default('Ekonomi');
            $table->unsignedInteger('harga_tiket')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kereta');
    }
};
