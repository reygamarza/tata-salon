<?php

namespace App\Services;

use App\Models\DetailKunjungan;
use App\Models\Layanan;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class JadwalService
{
    /**
     * Cek apakah slot kapster beririsan dengan penugasan aktif (Menunggu / Diproses).
     * Mengembalikan DetailKunjungan yang bentrok, atau null jika aman.
     */
    public function cekBentrok(int $idKapster, Carbon $waktuMulai, Carbon $waktuSelesai, ?int $excludeDetailId = null): ?DetailKunjungan
    {
        return DetailKunjungan::with(['kunjungan.pelanggan', 'layanan'])
            ->where('id_kapster', $idKapster)
            ->whereIn('status_layanan', ['Menunggu', 'Diproses'])
            ->when($excludeDetailId, fn ($q) => $q->where('id_detail', '!=', $excludeDetailId))
            ->where('waktu_mulai', '<', $waktuSelesai)
            ->where('waktu_selesai', '>', $waktuMulai)
            ->first();
    }

    /**
     * Validasi BR-01 sekaligus hitung waktu_selesai & snapshot harga_satuan.
     */
    public function siapkanItemLayanan(int $idLayanan, int $idKapster, string $waktuMulaiStr, ?int $excludeDetailId = null): array
    {
        $layanan = Layanan::findOrFail($idLayanan);
        $waktuMulai = Carbon::parse($waktuMulaiStr);
        $waktuSelesai = $waktuMulai->copy()->addMinutes($layanan->durasi_menit);

        $bentrok = $this->cekBentrok($idKapster, $waktuMulai, $waktuSelesai, $excludeDetailId);

        if ($bentrok) {
            $jamBentrok = $bentrok->waktu_mulai->format('H:i') . ' - ' . $bentrok->waktu_selesai->format('H:i');
            $namaPelanggan = $bentrok->kunjungan->pelanggan->nama_pelanggan ?? 'pelanggan lain';

            throw ValidationException::withMessages([
                'waktu_mulai' => "BR-01: Kapster sudah bertugas pukul {$jamBentrok} ({$namaPelanggan} - {$bentrok->layanan->nama_layanan}). Pilih jam atau kapster lain.",
            ]);
        }

        return [
            'id_layanan'    => $layanan->id_layanan,
            'id_kapster'    => $idKapster,
            'waktu_mulai'   => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'harga_satuan'  => $layanan->harga, // Snapshot harga saat dipesan
            'status_layanan'=> 'Menunggu',
        ];
    }
}
