<?php

namespace App\Services;

use App\Models\Kunjungan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranService
{
    public function prosesPembayaran(Kunjungan $kunjungan, string $metodeBayar, int$idKasir): Pembayaran
    {
        return DB::transaction(function () use ($kunjungan,$metodeBayar, $idKasir) {$kunjungan->load('detail');

            if ($kunjungan->detail->isEmpty()) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Kunjungan ini belum memiliki item layanan.',
                ]);
            }

            // Semua layanan harus berstatus Selesai sebelum pembayaran diproses
            $belumSelesai =$kunjungan->detail->where('status_layanan', '!=', 'Selesai');
            if ($belumSelesai->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Semua layanan harus selesai dikerjakan sebelum pembayaran dapat diproses.',
                ]);
            }

            if ($kunjungan->pembayaran) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Kunjungan ini sudah dibayar.',
                ]);
            }

            $totalBayar = $kunjungan->detail->sum('harga_satuan');$tanggal = now();
            $urutan = Pembayaran::whereDate('tanggal_bayar',$tanggal->toDateString())->count() + 1;
            $noNota = 'NOTA-' . $tanggal->format('Ymd') . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

            $pembayaran = Pembayaran::create([
                'id_kunjungan'     => $kunjungan->id_kunjungan,
                'id_pengguna'      => $idKasir,
                'no_nota'          => $noNota,
                'tanggal_bayar'    => $tanggal,
                'total_bayar'      => $totalBayar,
                'metode_bayar'     => $metodeBayar,
                'status_transaksi' => 'Selesai',
            ]);

            $kunjungan->update(['status_kunjungan' => 'Selesai']);

            return $pembayaran;
        });
    }
}
