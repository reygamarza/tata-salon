<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = ['nama_lengkap', 'username', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    public function kapster()
    {
        return $this->hasOne(Kapster::class, 'id_pengguna', 'id_pengguna');
    }

    public function kunjunganDicatat()
    {
        return $this->hasMany(Kunjungan::class, 'id_pengguna', 'id_pengguna');
    }

    public function pembayaranDiproses()
    {
        return $this->hasMany(Pembayaran::class, 'id_pengguna', 'id_pengguna');
    }
}
