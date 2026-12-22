<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\DetailKunjungan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        // Ringkasan performa kapster (hanya layanan dari transaksi Selesai)
        $performaKapster = DetailKunjungan::select(
                'id_kapster',
                DB::raw('COUNT(*) as jumlah_layanan'),
                DB::raw('SUM(harga_satuan) as total_jasa')
            )
            ->with('kapster')
            ->where('status_layanan', 'Selesai')
            ->whereHas('kunjungan.pembayaran', function ($q) use ($dari, $sampai) {
                $q->where('status_transaksi', 'Selesai')
                  ->whereDate('tanggal_bayar', '>=', $dari)
                  ->whereDate('tanggal_bayar', '<=', $sampai);
            })
            ->groupBy('id_kapster')
            ->orderByDesc('total_jasa')
            ->get();

        return view('pemilik.rekap', compact(
            'dari',
            'sampai',
            'transaksi',
            'totalPendapatan',
            'jumlahTransaksi',
            'performaKapster'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $dari = $request->input('dari', now()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $transaksi = Pembayaran::with(['kunjungan.pelanggan', 'kasir'])
            ->where('status_transaksi', 'Selesai')
            ->whereDate('tanggal_bayar', '>=', $dari)
            ->whereDate('tanggal_bayar', '<=', $sampai)
            ->orderBy('tanggal_bayar')
            ->get();

        $filename = "rekap-tatasalon-{$dari}-sd-{$sampai}.csv";

        return response()->streamDownload(function () use ($transaksi) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No. Nota', 'Tanggal Bayar', 'Pelanggan', 'Metode Bayar', 'Total Bayar', 'Kasir']);

            foreach ($transaksi as $trx) {
                fputcsv($handle, [
                    $trx->no_nota,
                    $trx->tanggal_bayar->format('Y-m-d H:i'),
                    $trx->kunjungan->pelanggan->nama_pelanggan ?? '-',
                    $trx->metode_bayar,
                    (int) $trx->total_bayar,
                    $trx->kasir->nama_lengkap ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
