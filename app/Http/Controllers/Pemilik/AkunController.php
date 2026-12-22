<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        $akun = Pengguna::orderBy('role')->orderBy('nama_lengkap')->get();
        return view('pemilik.akun', compact('akun'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username'     => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'password'     => ['required', 'string', 'min:6'],
            'role'         => ['required', 'in:Pemilik,Kasir'],
        ]);

        Pengguna::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'username'     => $data['username'],
            'password'     => Hash::make($data['password']),
            'role'         => $data['role'],
        ]);

        return back()->with('success', 'Akun ' . $data['role'] . ' berhasil ditambahkan.');
    }

    public function resetPassword(Request $request, Pengguna $pengguna)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:6'],
        ]);

        $pengguna->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password untuk ' . $pengguna->username . ' berhasil direset.');
    }
}
