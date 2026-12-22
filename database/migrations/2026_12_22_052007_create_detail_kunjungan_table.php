<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_kunjungan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_kunjungan')->constrained('kunjungan', 'id_kunjungan')->cascadeOnDelete();
            $table->foreignId('id_layanan')->constrained('layanan', 'id_layanan')->restrictOnDelete();
            $table->foreignId('id_kapster')->constrained('kapster', 'id_kapster')->restrictOnDelete();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->decimal('harga_satuan', 10, 2);
            $table->enum('status_layanan', ['Menunggu', 'Diproses', 'Selesai'])->default('Menunggu');
            $table->timestamps();

            $table->index(['id_kapster', 'waktu_mulai', 'waktu_selesai'], 'idx_slot_kapster');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_kunjungan');
    }
};
