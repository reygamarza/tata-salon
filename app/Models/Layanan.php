<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';

    protected $fillable = ['nama_layanan', 'harga', 'durasi_menit', 'status_aktif'];

    public function detailKunjungan()
    {
        return $this->hasMany(DetailKunjungan::class, 'id_layanan', 'id_layanan');
    }
}
