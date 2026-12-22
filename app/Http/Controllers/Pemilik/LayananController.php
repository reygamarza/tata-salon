<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('nama_layanan')->get();
        return view('pemilik.layanan', compact('layanan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:5'],
        ]);

        $data['status_aktif'] = true;
        Layanan::create($data);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:5'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $layanan->update([
            'nama_layanan' => $data['nama_layanan'],
            'harga'        => $data['harga'],
            'durasi_menit' => $data['durasi_menit'],
            'status_aktif' => $request->has('status_aktif'),
        ]);

        return back()->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function toggle(Layanan $layanan)
    {
        $layanan->update(['status_aktif' => !$layanan->status_aktif]);
        return back()->with('success', 'Status layanan berhasil diubah.');
    }
}
