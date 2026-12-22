<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = ['nama_pelanggan', 'no_hp'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_pelanggan', 'id_pelanggan');
    }
}
