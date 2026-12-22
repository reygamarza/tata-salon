<?php

namespace App\Http\Controllers\Kapster;

use App\Http\Controllers\Controller;
use App\Models\DetailKunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AntreanController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = Auth::user();
        $tanggal = $request->input('tanggal', now()->toDateString());
        $kapster = $pengguna->kapster;

        if (!$kapster) {
            abort(403, 'Akun ini belum terhubung dengan data kapster.');
        }

        $antrean = DetailKunjungan::with(['kunjungan.pelanggan', 'layanan'])
            ->where('id_kapster', $kapster->id_kapster)
            ->whereHas('kunjungan', fn ($q) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->orderBy('waktu_mulai')
            ->get();

        return view('kapster.antrean', compact('tanggal', 'kapster', 'antrean'));
    }

    public function updateStatus(Request $request, DetailKunjungan $detail)
    {
        $pengguna = Auth::user();
        $kapster = $pengguna->kapster;

        // Pastikan kapster hanya bisa mengubah status tugasnya sendiri
        if (!$kapster || $detail->id_kapster !== $kapster->id_kapster) {
            abort(403, 'Anda tidak berhak mengubah status penugasan kapster lain.');
        }

        if ($detail->kunjungan->pembayaran) {
            return back()->withErrors(['status' => 'Kunjungan ini sudah selesai dibayar.']);
        }

        $data = $request->validate([
            'status_layanan' => ['required', 'in:Menunggu,Diproses,Selesai'],
        ]);

        $detail->update(['status_layanan' => $data['status_layanan']]);

        $kunjungan = $detail->kunjungan->fresh('detail');
        if ($kunjungan->status_kunjungan !== 'Selesai') {
            if ($kunjungan->siap_dibayar) {
                $kunjungan->update(['status_kunjungan' => 'Siap Dibayar']);
            } elseif ($kunjungan->detail->contains('status_layanan', 'Diproses')) {
                $kunjungan->update(['status_kunjungan' => 'Diproses']);
            }
        }

        return back()->with('success', 'Status layanan diperbarui menjadi ' . $data['status_layanan'] . '.');
    }
}
