<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Kapster;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KapsterController extends Controller
{
    public function index()
    {
        $kapster = Kapster::with('pengguna')->orderBy('nama_kapster')->get();
        return view('pemilik.kapster', compact('kapster'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kapster' => ['required', 'string', 'max:100'],
            'no_hp'        => ['nullable', 'string', 'max:15'],
            'username'     => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'password'     => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data) {
            $pengguna = Pengguna::create([
                'nama_lengkap' => $data['nama_kapster'],
                'username'     => $data['username'],
                'password'     => Hash::make($data['password']),
                'role'         => 'Kapster',
            ]);

            Kapster::create([
                'id_pengguna'  => $pengguna->id_pengguna,
                'nama_kapster' => $data['nama_kapster'],
                'no_hp'        => $data['no_hp'],
                'status_aktif' => true,
            ]);
        });

        return back()->with('success', 'Kapster dan akun login berhasil dibuat.');
    }

    public function update(Request $request, Kapster $kapster)
    {
        $data = $request->validate([
            'nama_kapster' => ['required', 'string', 'max:100'],
            'no_hp'        => ['nullable', 'string', 'max:15'],
        ]);

        $kapster->update($data);
        $kapster->pengguna->update(['nama_lengkap' => $data['nama_kapster']]);

        return back()->with('success', 'Data kapster berhasil diperbarui.');
    }

    public function toggle(Kapster $kapster)
    {
        $kapster->update(['status_aktif' => !$kapster->status_aktif]);
        return back()->with('success', 'Status kapster berhasil diubah.');
    }
}
