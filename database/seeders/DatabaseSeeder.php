<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Pengguna;
use App\Models\Kapster;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Kunjungan;
use App\Models\DetailKunjungan;
use App\Models\Pembayaran;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pemilik & Kasir
        $pemilik = Pengguna::updateOrCreate(
            ['username' => 'pemilik'],
            [
                'nama_lengkap' => 'Budi kapallawd Owner',
                'password' => Hash::make('password'),
                'role' => 'Pemilik',
            ]
        );

        $kasir = Pengguna::updateOrCreate(
            ['username' => 'kasir'],
            [
                'nama_lengkap' => 'juju Kasir',
                'password' => Hash::make('password'),
                'role' => 'Kasir',
            ]
        );

        // 2. Akun & Data Kapster (3 Stylist Aktif)
        $dataKapster = [
            ['username' => 'adri', 'nama' => 'Adri', 'no_hp' => '081234567801'],
            ['username' => 'calvin', 'nama' => 'Calvin', 'no_hp' => '081234567802'],
            ['username' => 'naila', 'nama' => 'Naila', 'no_hp' => '081234567803'],
        ];

        $kapsterMap = [];
        foreach ($dataKapster as $k) {
            $user = Pengguna::updateOrCreate(
                ['username' => $k['username']],
                [
                    'nama_lengkap' => $k['nama'] . ' Stylist',
                    'password' => Hash::make('password'),
                    'role' => 'Kapster',
                ]
            );

            $kapsterMap[$k['username']] = Kapster::updateOrCreate(
                ['id_pengguna' => $user->id_pengguna],
                [
                    'nama_kapster' => $k['nama'],
                    'no_hp' => $k['no_hp'],
                    'status_aktif' => true,
                ]
            );
        }

        // 3. Katalog Layanan Salon
        $dataLayanan = [
            ['nama' => 'Potong Rambut', 'durasi' => 30, 'harga' => 45000],
            ['nama' => 'Creambath Traditional', 'durasi' => 45, 'harga' => 75000],
            ['nama' => 'Blow & Styling', 'durasi' => 30, 'harga' => 55000],
            ['nama' => 'Cuci & Catok', 'durasi' => 40, 'harga' => 60000],
            ['nama' => 'Hair Spa / Mask', 'durasi' => 60, 'harga' => 95000],
            ['nama' => 'Coloring (Full)', 'durasi' => 120, 'harga' => 250000],
            ['nama' => 'Smoothing', 'durasi' => 150, 'harga' => 350000],
            ['nama' => 'Hair Tonic & Pijat', 'durasi' => 20, 'harga' => 35000],
        ];

        $layananMap = [];
        foreach ($dataLayanan as $l) {
            $layananMap[$l['nama']] = Layanan::updateOrCreate(
                ['nama_layanan' => $l['nama']],
                [
                    'durasi_menit' => $l['durasi'],
                    'harga' => $l['harga'],
                    'status_aktif' => true,
                ]
            );
        }

        // 4. Data Pelanggan
        $dataPelanggan = [
            ['nama' => 'Aliyyah', 'hp' => '085611112222'],
            ['nama' => 'Resyani', 'hp' => '085633334444'],
            ['nama' => 'Aliya Putri', 'hp' => '081355556666'],
            ['nama' => 'Alisya', 'hp' => '082177778888'],
            ['nama' => 'Nadia', 'hp' => '087899990000'],
            ['nama' => 'Jubaedah', 'hp' => '089612345678'],
        ];

        $pelangganMap = [];
        foreach ($dataPelanggan as $p) {
            $pelangganMap[$p['nama']] = Pelanggan::firstOrCreate(
                ['no_hp' => $p['hp']],
                ['nama_pelanggan' => $p['nama']]
            );
        }

        // Hentikan pembuatan transaksi dummy jika sudah pernah dibuat (biar tidak dobel)
        if (Kunjungan::count() > 0) {
            return;
        }

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $twoDaysAgo = Carbon::today()->subDays(2);

        // Helper kecil biar rapi
        $buatKunjungan = function (
            $pelanggan,
            $tanggal,
            $jenis,
            $statusKunjungan,
            array $items,
            $bayar = null,
            $nota = null
        ) use ($kasir, $kapsterMap, $layananMap) {
            $noAntrean = Kunjungan::whereDate('tanggal_kunjungan', $tanggal->toDateString())->count() + 1;

            $kunjungan = Kunjungan::create([
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_pengguna' => $kasir->id_pengguna,
                'no_antrean' => $noAntrean,
                'tanggal_kunjungan' => $tanggal->toDateString(),
                'jenis_kunjungan' => $jenis,
                'status_kunjungan' => $statusKunjungan,
            ]);

            $total = 0;
            foreach ($items as $it) {
                $layanan = $layananMap[$it['layanan']];
                $kapster = $kapsterMap[$it['kapster']];
                $mulai = Carbon::parse($tanggal->toDateString() . ' ' . $it['jam']);
                $selesai = $mulai->copy()->addMinutes($layanan->durasi_menit);

                DetailKunjungan::create([
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'id_layanan' => $layanan->id_layanan,
                    'id_kapster' => $kapster->id_kapster,
                    'waktu_mulai' => $mulai,
                    'waktu_selesai' => $selesai,
                    'harga_satuan' => $layanan->harga,
                    'status_layanan' => $it['status'],
                ]);

                $total += $layanan->harga;
            }

            if ($bayar && $nota) {
                Pembayaran::create([
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'id_pengguna' => $kasir->id_pengguna,
                    'no_nota' => $nota,
                    'tanggal_bayar' => $tanggal->copy()->setTime(17, 0),
                    'total_bayar' => $total,
                    'metode_bayar' => $bayar,
                    'status_transaksi' => 'Selesai',
                ]);
            }
        };

        // --- A. DATA 2 HARI LALU (Untuk Riwayat & Rekap Pemilik) ---
        $buatKunjungan(
            $pelangganMap['Aliya Putri'],
            $twoDaysAgo,
            'Reservasi',
            'Selesai',
            [
                ['layanan' => 'Coloring (Full)', 'kapster' => 'adri', 'jam' => '10:00', 'status' => 'Selesai'],
                ['layanan' => 'Blow & Styling', 'kapster' => 'adri', 'jam' => '12:00', 'status' => 'Selesai'],
            ],
            'Non-tunai',
            'NOTA-' . $twoDaysAgo->format('Ymd') . '-001'
        );

        // --- B. DATA KEMARIN ---
        $buatKunjungan(
            $pelangganMap['Resyani'],
            $yesterday,
            'Walk-in',
            'Selesai',
            [
                ['layanan' => 'Smoothing', 'kapster' => 'naila', 'jam' => '11:00', 'status' => 'Selesai'],
            ],
            'Non-tunai',
            'NOTA-' . $yesterday->format('Ymd') . '-001'
        );

        $buatKunjungan(
            $pelangganMap['Aliyyah'],
            $yesterday,
            'Reservasi',
            'Selesai',
            [
                ['layanan' => 'Creambath Traditional', 'kapster' => 'calvin', 'jam' => '14:00', 'status' => 'Selesai'],
                ['layanan' => 'Cuci & Catok', 'kapster' => 'calvin', 'jam' => '15:00', 'status' => 'Selesai'],
            ],
            'Tunai',
            'NOTA-' . $yesterday->format('Ymd') . '-002'
        );

        // 1. Sudah Selesai & Lunas
        $buatKunjungan(
            $pelangganMap['Aliyyah'],
            $today,
            'Walk-in',
            'Selesai',
            [
                ['layanan' => 'Potong Rambut', 'kapster' => 'adri', 'jam' => '09:00', 'status' => 'Selesai'],
            ],
            'Tunai',
            'NOTA-' . $today->format('Ymd') . '-001'
        );

        $buatKunjungan(
            $pelangganMap['Resyani'],
            $today,
            'Reservasi',
            'Selesai',
            [
                ['layanan' => 'Blow & Styling', 'kapster' => 'adri', 'jam' => '10:00', 'status' => 'Selesai'],
                ['layanan' => 'Hair Tonic & Pijat', 'kapster' => 'adri', 'jam' => '10:30', 'status' => 'Selesai'],
            ],
            'Non-tunai',
            'NOTA-' . $today->format('Ymd') . '-002'
        );

        // 2. Siap Dibayar (Semua layanan selesai, belum ada baris pembayaran)
        $buatKunjungan(
            $pelangganMap['Aliya Putri'],
            $today,
            'Walk-in',
            'Siap Dibayar',
            [
                ['layanan' => 'Hair Spa / Mask', 'kapster' => 'calvin', 'jam' => '11:00', 'status' => 'Selesai'],
                ['layanan' => 'Potong Rambut', 'kapster' => 'calvin', 'jam' => '12:00', 'status' => 'Selesai'],
            ]
        );

        // 3. Sedang Diproses (Bagus buat demo Portal Kapster & tombol bayar disabled BR-02)
        $buatKunjungan(
            $pelangganMap['Alisya'],
            $today,
            'Reservasi',
            'Diproses',
            [
                ['layanan' => 'Creambath Traditional', 'kapster' => 'adri', 'jam' => '13:30', 'status' => 'Diproses'],
            ]
        );

        // 4. Menunggu / Terjadwal
        $buatKunjungan(
            $pelangganMap['Jubaedah'],
            $today,
            'Reservasi',
            'Terjadwal',
            [
                ['layanan' => 'Cuci & Catok', 'kapster' => 'adri', 'jam' => '15:00', 'status' => 'Menunggu'],
            ]
        );

        // 5. Contoh Kunjungan Batal
        $buatKunjungan(
            $pelangganMap['Nadia'],
            $today,
            'Reservasi',
            'Batal',
            [
                ['layanan' => 'Potong Rambut', 'kapster' => 'naila', 'jam' => '16:00', 'status' => 'Menunggu'],
            ]
        );
    }
}
