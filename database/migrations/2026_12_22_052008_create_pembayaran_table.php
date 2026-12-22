<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_kunjungan')->unique()->constrained('kunjungan', 'id_kunjungan')->restrictOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->string('no_nota', 30)->unique();
            $table->dateTime('tanggal_bayar');
            $table->decimal('total_bayar', 12, 2);
            $table->enum('metode_bayar', ['Tunai', 'Non-tunai']);
            $table->enum('status_transaksi', ['Belum Dibayar', 'Selesai'])->default('Selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
