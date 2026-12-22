<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kapster extends Model
{
    protected $table = 'kapster';
    protected $primaryKey = 'id_kapster';

    protected $fillable = ['id_pengguna', 'nama_kapster', 'no_hp', 'status_aktif'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detailKunjungan()
    {
        return $this->hasMany(DetailKunjungan::class, 'id_kapster', 'id_kapster');
    }
}
