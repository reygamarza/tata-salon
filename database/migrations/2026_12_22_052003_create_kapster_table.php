<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kapster', function (Blueprint $table) {
            $table->id('id_kapster');
            $table->foreignId('id_pengguna')->unique()->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->string('nama_kapster', 100);
            $table->string('no_hp', 15)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kapster');
    }
};
