<?php

namespace App\Http\Controllers\Kapster;

use App\Http\Controllers\Controller;
use App\Models\DetailKunjungan;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Services\JadwalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AntreanController extends Controller
{
    public function __construct(
        protected JadwalService $jadwalService
    ) {}

    public function index(Request $request)
    {
        $pengguna = Auth::user();
        $tanggal = $request->input('tanggal', now()->toDateString());
        $kapster = $pengguna->kapster;

        if (!$kapster) {
            abort(403, 'Akun ini belum terhubung dengan data kapster.');
        }

        $antrean = DetailKunjungan::with(['kunjungan.pelanggan', 'kunjungan.pembayaran', 'layanan'])
            ->where('id_kapster', $kapster->id_kapster)
            ->whereHas('kunjungan', fn ($q) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->orderBy('waktu_mulai')
            ->get();

        $ringkasan = [
            'menunggu' => $antrean->where('status_layanan', 'Menunggu')->count(),
            'diproses' => $antrean->where('status_layanan', 'Diproses')->count(),
            'selesai'  => $antrean->where('status_layanan', 'Selesai')->count(),
        ];

        $layananAktif = Layanan::where('status_aktif', true)->orderBy('nama_layanan')->get();

        return view('kapster.antrean', compact('tanggal', 'kapster', 'antrean', 'ringkasan', 'layananAktif'));
    }

    public function updateStatus(Request $request, DetailKunjungan $detail)
    {
        $pengguna = Auth::user();
        $kapster = $pengguna->kapster;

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
            } else {
                $kunjungan->update(['status_kunjungan' => 'Terjadwal']);
            }
        }

        return back()->with('success', 'Status layanan diperbarui menjadi ' . $data['status_layanan'] . '.');
    }

    public function tambahItem(Request $request, Kunjungan $kunjungan)
    {
        $pengguna = Auth::user();
        $kapster = $pengguna->kapster;

        if (!$kapster) {
            abort(403, 'Akun ini belum terhubung dengan data kapster.');
        }

        if ($kunjungan->pembayaran) {
            return back()->withErrors(['item' => 'Tidak dapat menambah layanan pada kunjungan yang sudah dibayar.']);
        }

        $data = $request->validate([
            'id_layanan'  => ['required', 'exists:layanan,id_layanan'],
            'waktu_mulai' => ['required', 'date'],
        ]);

        // Validasi BR-01 tetap dijalankan untuk kapster yang sedang login
        $itemData = $this->jadwalService->siapkanItemLayanan(
            $data['id_layanan'],
            $kapster->id_kapster,
            $data['waktu_mulai']
        );

        $kunjungan->detail()->create($itemData);

        if ($kunjungan->status_kunjungan === 'Siap Dibayar') {
            $kunjungan->update(['status_kunjungan' => 'Diproses']);
        }

        return back()->with('success', 'Layanan tambahan (Add-on) berhasil ditambahkan ke tagihan pelanggan.');
    }

    public function riwayat(Request $request)
    {
        $pengguna = Auth::user();
        $kapster = $pengguna->kapster;

        if (!$kapster) {
            abort(403, 'Akun ini belum terhubung dengan data kapster.');
        }

        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $riwayat = DetailKunjungan::with(['kunjungan.pelanggan', 'layanan'])
            ->where('id_kapster', $kapster->id_kapster)
            ->where('status_layanan', 'Selesai')
            ->whereHas('kunjungan', function ($q) use ($dari, $sampai) {
                $q->whereDate('tanggal_kunjungan', '>=', $dari)
                  ->whereDate('tanggal_kunjungan', '<=', $sampai);
            })
            ->orderByDesc('waktu_mulai')
            ->get();

        $totalLayanan = $riwayat->count();
        $totalNilaiJasa = $riwayat->sum('harga_satuan');

        return view('kapster.riwayat', compact('kapster', 'dari', 'sampai', 'riwayat', 'totalLayanan', 'totalNilaiJasa'));
    }

    public function akun()
    {
        $user = Auth::user();
        $kapster = $user->kapster;

        if (!$kapster) {
            abort(403, 'Akun ini belum terhubung dengan data kapster.');
        }

        return view('kapster.akun', compact('user', 'kapster'));
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ]);


        /** @var \App\Models\Pengguna $user */
        $user = Auth::user();

        if (!Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($data['password_baru'])]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
