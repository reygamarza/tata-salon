<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id('id_kunjungan');
            $table->foreignId('id_pelanggan')->constrained('pelanggan', 'id_pelanggan')->restrictOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->enum('jenis_kunjungan', ['Reservasi', 'Walk-in']);
            $table->date('tanggal_kunjungan');
            $table->integer('no_antrean');
            $table->enum('status_kunjungan', ['Terjadwal', 'Diproses', 'Siap Dibayar', 'Selesai', 'Batal'])->default('Terjadwal');
            $table->timestamps();

            $table->unique(['tanggal_kunjungan', 'no_antrean']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
