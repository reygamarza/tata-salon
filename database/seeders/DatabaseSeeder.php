<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna
        $pemilikId = DB::table('pengguna')->insertGetId([
            'nama_lengkap' => 'Owner TataSalon',
            'username' => 'pemilik',
            'password' => Hash::make('password'),
            'role' => 'Pemilik',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kasirId = DB::table('pengguna')->insertGetId([
            'nama_lengkap' => 'Kasir Utama',
            'username' => 'kasir',
            'password' => Hash::make('password'),
            'role' => 'Kasir',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kapster1User = DB::table('pengguna')->insertGetId([
            'nama_lengkap' => 'Sari Stylist',
            'username' => 'sari',
            'password' => Hash::make('password'),
            'role' => 'Kapster',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kapster2User = DB::table('pengguna')->insertGetId([
            'nama_lengkap' => 'Rani Stylist',
            'username' => 'rani',
            'password' => Hash::make('password'),
            'role' => 'Kapster',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Data Kapster
        DB::table('kapster')->insert([
            ['id_pengguna' => $kapster1User, 'nama_kapster' => 'Sari', 'no_hp' => '081234567891', 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengguna' => $kapster2User, 'nama_kapster' => 'Rani', 'no_hp' => '081234567892', 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Data Layanan Contoh
        DB::table('layanan')->insert([
            ['nama_layanan' => 'Potong Rambut', 'harga' => 50000, 'durasi_menit' => 45, 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_layanan' => 'Creambath', 'harga' => 80000, 'durasi_menit' => 60, 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_layanan' => 'Hair Coloring', 'harga' => 250000, 'durasi_menit' => 120, 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_layanan' => 'Smoothing', 'harga' => 300000, 'durasi_menit' => 150, 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_layanan' => 'Blow & Styling', 'harga' => 60000, 'durasi_menit' => 30, 'status_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}   
