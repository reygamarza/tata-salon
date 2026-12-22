<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $transaksi = Pembayaran::with(['kunjungan.pelanggan', 'kasir'])
            ->where('status_transaksi', 'Selesai')
            ->whereDate('tanggal_bayar', '>=', $dari)
            ->whereDate('tanggal_bayar', '<=', $sampai)
            ->orderByDesc('tanggal_bayar')
            ->get();

        $totalPendapatan = $transaksi->sum('total_bayar');
        $jumlahTransaksi = $transaksi->count();

        return view('pemilik.rekap', compact(
            'dari',
            'sampai',
            'transaksi',
            'totalPendapatan',
            'jumlahTransaksi'
        ));
    }
}
