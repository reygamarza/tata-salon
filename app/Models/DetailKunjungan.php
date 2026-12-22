<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKunjungan extends Model
{
    protected $table = 'detail_kunjungan';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_kunjungan',
        'id_layanan',
        'id_kapster',
        'waktu_mulai',
        'waktu_selesai',
        'harga_satuan',
        'status_layanan',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }

    public function kapster()
    {
        return $this->belongsTo(Kapster::class, 'id_kapster', 'id_kapster');
    }
}
