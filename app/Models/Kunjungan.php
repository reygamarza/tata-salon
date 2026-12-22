<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'id_pelanggan',
        'id_pengguna',
        'jenis_kunjungan',
        'tanggal_kunjungan',
        'no_antrean',
        'status_kunjungan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function kasir()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detail()
    {
        return $this->hasMany(DetailKunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_kunjungan', 'id_kunjungan');
    }

    // Helper: Hitung total tagihan live dari detail_kunjungan (Perbaikan #2)
    public function getTotalTagihanAttribute()
    {
        return $this->detail->sum('harga_satuan');
    }

    // Helper: Cek apakah semua item sudah Selesai (BR-02)
    public function getSiapDibayarAttribute()
    {
        return $this->detail->isNotEmpty() && $this->detail->every(fn ($item) => $item->status_layanan === 'Selesai');
    }
}
